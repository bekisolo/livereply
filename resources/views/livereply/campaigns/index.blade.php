@extends('livereply.layouts.app')
@section('title', 'Campaigns')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Campaigns</h1>
        <a href="{{ route('campaigns.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Campaign
        </a>
    </div>

    <div class="flex gap-2 mb-6">
        <a href="{{ route('campaigns.index') }}" class="px-3 py-1.5 text-sm rounded-lg {{ !request('status') ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">All</a>
        <a href="{{ route('campaigns.index', ['status' => 'active']) }}" class="px-3 py-1.5 text-sm rounded-lg {{ request('status') === 'active' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Active</a>
        <a href="{{ route('campaigns.index', ['status' => 'paused']) }}" class="px-3 py-1.5 text-sm rounded-lg {{ request('status') === 'paused' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Paused</a>
        <a href="{{ route('campaigns.index', ['status' => 'completed']) }}" class="px-3 py-1.5 text-sm rounded-lg {{ request('status') === 'completed' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Completed</a>
        <a href="{{ route('campaigns.index', ['status' => 'archived']) }}" class="px-3 py-1.5 text-sm rounded-lg {{ request('status') === 'archived' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Archived</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Platform</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Comments</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Auto-Replies</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($campaigns as $campaign)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <a href="{{ route('campaigns.show', $campaign) }}" class="text-sm font-medium text-gray-900 hover:text-indigo-600">{{ $campaign->name }}</a>
                                @if($campaign->target_url)
                                    <p class="text-xs text-gray-500 mt-0.5 truncate max-w-xs">{{ $campaign->target_url }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $campaign->platformConnection?->platform?->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">@include('livereply.campaigns._status-badge', ['status' => $campaign->status])</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $campaign->comments_count }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $campaign->auto_replies_count }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $campaign->created_at->format('M j, Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('campaigns.edit', $campaign) }}" class="text-sm text-indigo-600 hover:text-indigo-500 mr-3">Edit</a>
                                <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="inline" onsubmit="return confirm('Delete this campaign?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-500">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <p class="text-gray-500 mb-4">No campaigns yet.</p>
                                <a href="{{ route('campaigns.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">Create Campaign</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $campaigns->links() }}</div>
</div>
@endsection
