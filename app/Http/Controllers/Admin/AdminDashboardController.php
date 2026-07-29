<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManualAccessGrant;
use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_members' => User::whereHas('roles', fn($q) => $q->where('slug', 'member'))->count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'active_packages' => Package::where('is_active', true)->count(),
            'published_videos' => Video::where('publication_status', 'published')->count(),
            'pending_payments' => DB::table('payments')->where('status', 'pending')->count(),
            'revenue' => DB::table('payments')->where('status', 'completed')->sum('amount'),
        ];

        $recentPayments = DB::table('payments')
            ->where('status', 'completed')
            ->orderByDesc('paid_at')
            ->limit(10)
            ->get();

        $quickActions = $this->getQuickActions();

        return view('admin.dashboard.index', compact(
            'stats',
            'recentPayments',
            'quickActions'
        ));
    }

    private function getQuickActions(): array
    {
        $user = auth()->user();
        $actions = [];

        if ($user->isSuperAdmin()) {
            $actions[] = ['label' => 'افزودن پکیج', 'route' => route('admin.packages.create'), 'color' => 'indigo'];
            $actions[] = ['label' => 'افزودن ویدیو', 'route' => route('admin.videos.create'), 'color' => 'emerald'];
        }

        $actions[] = ['label' => 'مدیریت اشتراک‌ها', 'route' => route('admin.subscriptions.index'), 'color' => 'violet'];

        return $actions;
    }
}
