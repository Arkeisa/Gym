<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Video;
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
            'blocked_users' => User::where('status', 'blocked')->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'active_packages' => Package::where('is_active', true)->count(),
            'published_videos' => Video::where('publication_status', 'published')->count(),
            'revenue' => DB::table('payments')->where('status', 'completed')->sum('amount'),
        ];

        $quickActions = $this->getQuickActions();

        return view('admin.dashboard.index', compact('stats', 'quickActions'));
    }

    private function getQuickActions(): array
    {
        $user = auth()->user();
        $actions = [];

        $actions[] = ['label' => 'مدیریت کاربران و دسترسی‌ها', 'route' => route('admin.subscriptions.index'), 'color' => 'violet'];

        if ($user->isSuperAdmin()) {
            $actions[] = ['label' => 'افزودن پکیج', 'route' => route('admin.packages.create'), 'color' => 'indigo'];
            $actions[] = ['label' => 'افزودن ویدیو', 'route' => route('admin.videos.create'), 'color' => 'emerald'];
        }

        return $actions;
    }
}
