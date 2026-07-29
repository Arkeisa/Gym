<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function revenue(Request $request)
    {
        $this->authorize('viewAny', \App\Models\Payment::class);

        $request->validate([
            'period' => 'nullable|in:daily,weekly,monthly,yearly',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $period = $request->input('period', 'monthly');
        $dateFrom = $request->input('date_from', now()->subYear());
        $dateTo = $request->input('date_to', now());

        $format = match ($period) {
            'daily' => '%Y-%m-%d',
            'weekly' => '%Y-W%u',
            'monthly' => '%Y-%m',
            'yearly' => '%Y',
        };

        $revenue = DB::table('payments')
            ->where('status', 'completed')
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->select(
                DB::raw("DATE_FORMAT(created_at, '{$format}') as period"),
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as transaction_count')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $totalRevenue = $revenue->sum('total');
        $totalTransactions = $revenue->sum('transaction_count');
        $averageTransaction = $totalTransactions > 0 ? round($totalRevenue / $totalTransactions) : 0;

        return view('admin.reports.revenue', compact(
            'revenue',
            'totalRevenue',
            'totalTransactions',
            'averageTransaction',
            'period'
        ));
    }

    public function membership(Request $request)
    {
        $this->authorize('viewAny', \App\Models\Subscription::class);

        $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $dateFrom = $request->input('date_from', now()->subYear());
        $dateTo = $request->input('date_to', now());

        $monthlySignups = DB::table('subscriptions')
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('COUNT(*) as signups'),
                DB::raw("SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active"),
                DB::raw("SUM(CASE WHEN status = 'canceled' THEN 1 ELSE 0 END) as cancelled")
            )
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $packageBreakdown = DB::table('subscriptions')
            ->join('packages', 'packages.id', '=', 'subscriptions.package_id')
            ->select('packages.name', DB::raw('COUNT(*) as count'))
            ->where('subscriptions.status', 'active')
            ->groupBy('packages.name')
            ->orderByDesc('count')
            ->get();

        $retentionRate = DB::table('subscriptions')
            ->where('created_at', '<', now()->subMonth())
            ->select(
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as retained")
            )
            ->first();

        $rate = $retentionRate->total > 0
            ? round(($retentionRate->retained / $retentionRate->total) * 100, 1)
            : 0;

        return view('admin.reports.membership', compact(
            'monthlySignups',
            'packageBreakdown',
            'rate'
        ));
    }

    public function videoViews(Request $request)
    {
        $this->authorize('viewAny', \App\Models\Video::class);

        $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $dateFrom = $request->input('date_from', now()->subYear());
        $dateTo = $request->input('date_to', now());

        $topVideos = DB::table('video_views')
            ->join('videos', 'videos.id', '=', 'video_views.video_id')
            ->select('videos.title', DB::raw('COUNT(*) as view_count'))
            ->whereBetween('video_views.created_at', [$dateFrom, $dateTo])
            ->groupBy('videos.id', 'videos.title')
            ->orderByDesc('view_count')
            ->limit(20)
            ->get();

        $viewsOverTime = DB::table('video_views')
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d') as date"),
                DB::raw('COUNT(*) as views')
            )
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $categoryViews = DB::table('video_views')
            ->join('videos', 'videos.id', '=', 'video_views.video_id')
            ->join('category_video', 'category_video.video_id', '=', 'videos.id')
            ->join('video_categories', 'video_categories.id', '=', 'category_video.category_id')
            ->select('video_categories.name', DB::raw('COUNT(*) as views'))
            ->whereBetween('video_views.created_at', [$dateFrom, $dateTo])
            ->groupBy('video_categories.id', 'video_categories.name')
            ->orderByDesc('views')
            ->get();

        return view('admin.reports.video-views', compact(
            'topVideos',
            'viewsOverTime',
            'categoryViews'
        ));
    }
}
