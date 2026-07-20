@extends('livereply.layouts.app')
@section('title', 'Comment - ' . $campaign->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('campaigns.comments.index', $campaign) }}" class="text-sm text-indigo-600 hover:text-indigo-500">&larr; Back to Comments</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex items-start gap-4">
            <img class="w-12 h-12 rounded-full" src="{{ $comment->author_avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($comment->author_name) }}" alt="">
            <div class="flex-1">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">{{ $comment->author_name }}</h2>
                    <span class="text-sm text-gray-500">{{ $comment->created_at->format('F j, Y g:i A') }}</span>
                </div>
                <p class="mt-3 text-gray-700 whitespace-pre-wrap">{{ $comment->content }}</p>
                <div class="flex items-center gap-3 mt-4">
                    @if($comment->sentiment === 'positive')
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 100-2 1 1 0 000 2zm6-1a1 1 0 11-2 0 1 1 0 012 0zm-.464 3.828a1 1 0 00-1.414-1.414 3 3 0 01-4.242 0 1 1 0 00-1.415 1.414 5 5 0 007.07 0z"/></svg>
                            Positive
                        </span>
                    @elseif($comment->sentiment === 'negative')
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 100-2 1 1 0 000 2zm6-1a1 1 0 11-2 0 1 1 0 012 0zm-.464 4.828a1 1 0 001.414-1.414 3 3 0 00-4.242 0 1 1 0 00-1.415 1.414 5 5 0 007.07 0z"/></svg>
                            Negative
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Neutral</span>
                    @endif
                    <span class="text-sm text-gray-500">Intent Score:</span>
                    <div class="flex items-center gap-1">
                        <div class="w-20 bg-gray-200 rounded-full h-2">
                            <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $comment->intent_score }}%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">{{ $comment->intent_score }}%</span>
                    </div>
                    @if($comment->language)
                        <span class="text-sm text-gray-500">Language: {{ strtoupper($comment->language) }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Replies ({{ $comment->replyLogs->where('status', 'sent')->count() }})</h3>
        <div class="space-y-4">
            @forelse($comment->replyLogs as $log)
                <div class="flex gap-3 p-4 bg-gray-50 rounded-lg">
                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-900">Auto-Reply {{ $log->autoReply?->name ?? 'Manual' }}</span>
                            <span class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-gray-700 mt-1">{{ $log->content }}</p>
                        @if($log->status === 'sent')
                            <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded text-xs font-medium bg-emerald-100 text-emerald-800">Sent</span>
                        @elseif($log->status === 'failed')
                            <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded text-xs font-medium bg-red-100 text-red-800">Failed: {{ $log->error_message }}</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded text-xs font-medium bg-amber-100 text-amber-800">Pending</span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-4">No replies yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
