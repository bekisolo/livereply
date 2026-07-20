@extends('livereply.layouts.app')
@section('title', $campaign->name)

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('campaigns.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">&larr; Back to Campaigns</a>
        <div class="flex items-center justify-between mt-2">
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-gray-900">{{ $campaign->name }}</h1>
                @include('livereply.campaigns._status-badge', ['status' => $campaign->status])
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('campaigns.edit', $campaign) }}" class="px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition">Edit Campaign</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Platform</p>
            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $campaign->platformConnection?->platform?->name ?? 'N/A' }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Target</p>
            <p class="text-lg font-semibold text-gray-900 mt-1 truncate">{{ $campaign->target_url ?: $campaign->target_id ?: 'N/A' }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Auto-Reply</p>
            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $campaign->auto_reply_enabled ? 'Enabled' : 'Disabled' }} @if($campaign->auto_reply_enabled)({{ $campaign->reply_delay_seconds }}s delay)@endif</p>
        </div>
    </div>

    <div class="border-b border-gray-200 mb-6">
        <nav class="flex gap-6">
            <a href="#overview" class="tab-link active pb-3 text-sm font-medium text-indigo-600 border-b-2 border-indigo-600" data-tab="overview">Overview</a>
            <a href="#comments" class="tab-link pb-3 text-sm font-medium text-gray-500 hover:text-gray-700" data-tab="comments">Comments ({{ $campaign->comments_count ?? $campaign->comments->count() }})</a>
            <a href="{{ route('campaigns.auto-replies.index', $campaign) }}" class="pb-3 text-sm font-medium text-gray-500 hover:text-gray-700">Auto-Replies ({{ $campaign->autoReplies->count() }})</a>
            <a href="{{ route('analytics.index', ['campaign_id' => $campaign->id]) }}" class="pb-3 text-sm font-medium text-gray-500 hover:text-gray-700">Analytics</a>
        </nav>
    </div>

    <div id="tab-overview" class="tab-content">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Campaign Details</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><dt class="text-sm text-gray-500">Created</dt><dd class="text-sm font-medium text-gray-900">{{ $campaign->created_at->format('F j, Y g:i A') }}</dd></div>
                <div><dt class="text-sm text-gray-500">Target Type</dt><dd class="text-sm font-medium text-gray-900">{{ ucfirst($campaign->target_type) }}</dd></div>
                <div><dt class="text-sm text-gray-500">Platform Account</dt><dd class="text-sm font-medium text-gray-900">{{ $campaign->platformConnection?->account_name ?? 'N/A' }}</dd></div>
                <div><dt class="text-sm text-gray-500">Auto-Replies</dt><dd class="text-sm font-medium text-gray-900">{{ $campaign->autoReplies->count() }} rules</dd></div>
            </dl>
        </div>
        <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Recent Comments</h2>
                <a href="{{ route('campaigns.comments.index', $campaign) }}" class="text-sm text-indigo-600 hover:text-indigo-500">View All</a>
            </div>
            <div class="space-y-3">
                @forelse($campaign->comments->take(5) as $comment)
                    <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                        <img class="w-8 h-8 rounded-full" src="{{ $comment->author_avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($comment->author_name) }}" alt="">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ $comment->author_name }}</p>
                            <p class="text-sm text-gray-600">{{ Str::limit($comment->content, 120) }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                @if($comment->is_replied)<span class="text-xs text-emerald-600">Replied</span>@endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">No comments yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div id="tab-comments" class="tab-content hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <a href="{{ route('campaigns.comments.index', $campaign) }}" class="text-sm text-indigo-600 hover:text-indigo-500">Manage all comments &rarr;</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.tab-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.tab-link').forEach(l => l.classList.remove('active', 'text-indigo-600', 'border-indigo-600'));
            this.classList.add('active', 'text-indigo-600', 'border-indigo-600');
            this.classList.add('border-b-2', 'border-indigo-600');
            document.querySelectorAll('.tab-content').forEach(tc => tc.classList.add('hidden'));
            const tab = this.dataset.tab;
            const target = document.getElementById('tab-' + tab);
            if (target) target.classList.remove('hidden');
        });
    });
</script>
@endpush
@endsection
