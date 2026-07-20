@extends('livereply.layouts.app')
@section('title', 'Analytics')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Analytics</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" class="flex items-center gap-3">
            <label class="text-sm font-medium text-gray-700">Campaign:</label>
            <select name="campaign_id" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500" onchange="this.form.submit()">
                <option value="">All Campaigns</option>
                @foreach($campaigns as $c)
                    <option value="{{ $c->id }}" {{ $selectedCampaign?->id === $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            @if($selectedCampaign)
                <a href="{{ route('analytics.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">Clear filter</a>
            @endif
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500">Total Comments</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalComments) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500">Total Replies</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalReplies) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500">Unreplied</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($unrepliedCount) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500">Avg Intent Score</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($avgIntentScore ?? 0, 1) }}%</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500">Reply Rate</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalComments > 0 ? round(($totalReplies / $totalComments) * 100) : 0 }}%</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Comments Over Time</h2>
            <canvas id="commentsChart" height="200"></canvas>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Sentiment Distribution</h2>
            <canvas id="sentimentChart" height="200"></canvas>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Replies Over Time</h2>
        <canvas id="repliesChart" height="200"></canvas>
    </div>
</div>
@endsection

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@push('scripts')
<script>
    new Chart(document.getElementById('commentsChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($commentsOverTime->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M j'))) !!},
            datasets: [{
                label: 'Comments',
                data: {!! json_encode($commentsOverTime->pluck('count')) !!},
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: '#f3f4f6' } }, x: { grid: { display: false } } }
        }
    });

    new Chart(document.getElementById('sentimentChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($sentimentDistribution->pluck('sentiment')->map(fn($s) => ucfirst($s))) !!},
            datasets: [{
                data: {!! json_encode($sentimentDistribution->pluck('count')) !!},
                backgroundColor: ['#10b981', '#6366f1', '#ef4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    new Chart(document.getElementById('repliesChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($repliesOverTime->pluck('date')->unique()->values()->map(fn($d) => \Carbon\Carbon::parse($d)->format('M j'))) !!},
            datasets: [
                {
                    label: 'Sent',
                    data: {!! json_encode($repliesOverTime->where('status', 'sent')->pluck('count')) !!},
                    backgroundColor: '#10b981'
                },
                {
                    label: 'Failed',
                    data: {!! json_encode($repliesOverTime->where('status', 'failed')->pluck('count')) !!},
                    backgroundColor: '#ef4444'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                x: { grid: { display: false }, stacked: true }
            }
        }
    });
</script>
@endpush
