@extends('gym.layouts.admin')

@section('title', 'Reports')

@section('content')
<div class="space-y-6" x-data="reportsPage()">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">Reports</h1>
        <div class="flex items-center gap-3">
            <input type="date" name="date_from" x-model="dateFrom"
                class="rounded-lg border border-gray-600 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
            <span class="text-gray-400">to</span>
            <input type="date" name="date_to" x-model="dateTo"
                class="rounded-lg border border-gray-600 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
            <button @click="applyFilter()" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 transition">Apply</button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-xl bg-gray-800 p-5 border border-gray-700">
            <p class="text-sm font-medium text-gray-400">Total Revenue</p>
            <p class="mt-1 text-2xl font-bold text-white">${{ number_format($summary['total_revenue'] ?? 0, 2) }}</p>
            <p class="mt-1 text-xs {{ ($summary['revenue_trend'] ?? 0) >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                {{ ($summary['revenue_trend'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($summary['revenue_trend'] ?? 0, 1) }}% vs previous period
            </p>
        </div>
        <div class="rounded-xl bg-gray-800 p-5 border border-gray-700">
            <p class="text-sm font-medium text-gray-400">New Members</p>
            <p class="mt-1 text-2xl font-bold text-white">{{ number_format($summary['new_members'] ?? 0) }}</p>
            <p class="mt-1 text-xs {{ ($summary['members_trend'] ?? 0) >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                {{ ($summary['members_trend'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($summary['members_trend'] ?? 0, 1) }}% vs previous period
            </p>
        </div>
        <div class="rounded-xl bg-gray-800 p-5 border border-gray-700">
            <p class="text-sm font-medium text-gray-400">Total Views</p>
            <p class="mt-1 text-2xl font-bold text-white">{{ number_format($summary['total_views'] ?? 0) }}</p>
            <p class="mt-1 text-xs {{ ($summary['views_trend'] ?? 0) >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                {{ ($summary['views_trend'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($summary['views_trend'] ?? 0, 1) }}% vs previous period
            </p>
        </div>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700">
        <div class="border-b border-gray-700">
            <nav class="flex gap-0 px-6" aria-label="Tabs">
                <button @click="activeTab = 'revenue'" :class="activeTab === 'revenue' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-400 hover:border-gray-600 hover:text-gray-300'"
                    class="border-b-2 px-4 py-3 text-sm font-medium transition">Revenue</button>
                <button @click="activeTab = 'membership'" :class="activeTab === 'membership' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-400 hover:border-gray-600 hover:text-gray-300'"
                    class="border-b-2 px-4 py-3 text-sm font-medium transition">Membership</button>
                <button @click="activeTab = 'videos'" :class="activeTab === 'videos' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-400 hover:border-gray-600 hover:text-gray-300'"
                    class="border-b-2 px-4 py-3 text-sm font-medium transition">Video Views</button>
            </nav>
        </div>
        <div class="p-6">
            <div x-show="activeTab === 'revenue'">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-white">Revenue Over Time</h3>
                </div>
                <div class="relative h-80 w-full">
                    <canvas id="revenueChart"></canvas>
                </div>
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-lg bg-gray-900 p-4">
                        <p class="text-sm text-gray-400">Monthly Recurring</p>
                        <p class="text-lg font-bold text-white">${{ number_format($revenue['mrr'] ?? 0, 2) }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-900 p-4">
                        <p class="text-sm text-gray-400">Avg. Subscription Value</p>
                        <p class="text-lg font-bold text-white">${{ number_format($revenue['avg_value'] ?? 0, 2) }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-900 p-4">
                        <p class="text-sm text-gray-400">Churn Rate</p>
                        <p class="text-lg font-bold text-white">{{ number_format($revenue['churn_rate'] ?? 0, 1) }}%</p>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'membership'">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-white">Membership Growth</h3>
                </div>
                <div class="relative h-80 w-full">
                    <canvas id="membershipChart"></canvas>
                </div>
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-lg bg-gray-900 p-4">
                        <p class="text-sm text-gray-400">Active Members</p>
                        <p class="text-lg font-bold text-white">{{ number_format($membership['active'] ?? 0) }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-900 p-4">
                        <p class="text-sm text-gray-400">New This Period</p>
                        <p class="text-lg font-bold text-white">{{ number_format($membership['new'] ?? 0) }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-900 p-4">
                        <p class="text-sm text-gray-400">Cancelled</p>
                        <p class="text-lg font-bold text-white">{{ number_format($membership['cancelled'] ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'videos'">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-white">Video Views</h3>
                </div>
                <div class="relative h-80 w-full">
                    <canvas id="videoViewsChart"></canvas>
                </div>
                <div class="mt-6">
                    <h4 class="text-sm font-semibold text-white mb-3">Top Videos</h4>
                    <div class="space-y-2">
                        @foreach($topVideos ?? [] as $video)
                            <div class="flex items-center justify-between rounded-lg bg-gray-900 px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-medium text-gray-400">#{{ $loop->iteration }}</span>
                                    <span class="text-sm text-white">{{ $video->title }}</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-300">{{ number_format($video->views_count ?? $video->views ?? 0) }} views</span>
                            </div>
                        @endforeach
                        @if(!isset($topVideos) || $topVideos->isEmpty())
                            <p class="text-sm text-gray-400 text-center py-4">No video data available.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
function reportsPage() {
    return {
        activeTab: 'revenue',
        dateFrom: '{{ request('date_from', now()->subDays(30)->format('Y-m-d')) }}',
        dateTo: '{{ request('date_to', now()->format('Y-m-d')) }}',
        applyFilter() {
            const params = new URLSearchParams(window.location.search);
            params.set('date_from', this.dateFrom);
            params.set('date_to', this.dateTo);
            window.location.search = params.toString();
        },
        init() {
            this.$watch('activeTab', (tab) => {
                this.$nextTick(() => this.initCharts(tab));
            });
            this.initCharts('revenue');
        },
        initCharts(tab) {
            const chartConfigs = {
                revenue: { id: 'revenueChart', data: @json($revenue['chart'] ?? []) },
                membership: { id: 'membershipChart', data: @json($membership['chart'] ?? []) },
                videos: { id: 'videoViewsChart', data: @json($videoViews['chart'] ?? []) },
            };
            const config = chartConfigs[tab];
            if (!config) return;
            const canvas = document.getElementById(config.id);
            if (!canvas) return;
            const existing = Chart.getChart(canvas);
            if (existing) existing.destroy();
            const labels = config.data.map(d => d.label || d.date || d.name || '');
            const values = config.data.map(d => d.value || d.count || d.amount || 0);
            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: tab,
                        data: values,
                        backgroundColor: '#4F46E5',
                        borderRadius: 6,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#374151' } },
                        x: { grid: { display: false } },
                    },
                },
            });
        },
    }
}
</script>
@endsection
