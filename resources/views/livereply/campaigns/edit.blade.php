@extends('livereply.layouts.app')
@section('title', 'Edit Campaign')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('campaigns.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">&larr; Back to Campaigns</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Edit Campaign</h1>
    </div>

    <form action="{{ route('campaigns.update', $campaign) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Campaign Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $campaign->name) }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="platform_connection_id" class="block text-sm font-medium text-gray-700 mb-1">Platform Connection</label>
            <select name="platform_connection_id" id="platform_connection_id" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Select a platform...</option>
                @foreach($platformConnections as $conn)
                    <option value="{{ $conn->id }}" {{ old('platform_connection_id', $campaign->platform_connection_id) == $conn->id ? 'selected' : '' }}>{{ $conn->account_name }} ({{ $conn->platform->name }})</option>
                @endforeach
            </select>
            @error('platform_connection_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" id="status" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="active" {{ old('status', $campaign->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="paused" {{ old('status', $campaign->status) === 'paused' ? 'selected' : '' }}>Paused</option>
                    <option value="completed" {{ old('status', $campaign->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="archived" {{ old('status', $campaign->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
                @error('status')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="target_type" class="block text-sm font-medium text-gray-700 mb-1">Target Type</label>
                <select name="target_type" id="target_type" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="post" {{ old('target_type', $campaign->target_type) === 'post' ? 'selected' : '' }}>Post</option>
                    <option value="video" {{ old('target_type', $campaign->target_type) === 'video' ? 'selected' : '' }}>Video</option>
                    <option value="page" {{ old('target_type', $campaign->target_type) === 'page' ? 'selected' : '' }}>Page</option>
                    <option value="thread" {{ old('target_type', $campaign->target_type) === 'thread' ? 'selected' : '' }}>Thread</option>
                </select>
                @error('target_type')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="target_url" class="block text-sm font-medium text-gray-700 mb-1">Target URL</label>
                <input type="url" name="target_url" id="target_url" value="{{ old('target_url', $campaign->target_url) }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('target_url')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="target_id" class="block text-sm font-medium text-gray-700 mb-1">Target ID</label>
                <input type="text" name="target_id" id="target_id" value="{{ old('target_id', $campaign->target_id) }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('target_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <h3 class="text-sm font-medium text-gray-700 mb-3">Auto-Reply Settings</h3>
            <div class="space-y-4 bg-gray-50 rounded-lg p-4">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="auto_reply_enabled" value="1" {{ old('auto_reply_enabled', $campaign->auto_reply_enabled) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <span class="text-sm text-gray-700">Enable auto-reply</span>
                </label>
                <div>
                    <label for="reply_delay_seconds" class="block text-sm text-gray-600 mb-1">Reply Delay (seconds)</label>
                    <input type="number" name="reply_delay_seconds" id="reply_delay_seconds" value="{{ old('reply_delay_seconds', $campaign->reply_delay_seconds) }}" min="0" max="3600" class="w-32 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('reply_delay_seconds')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">Update Campaign</button>
            <a href="{{ route('campaigns.show', $campaign) }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</a>
        </div>
    </form>
</div>
@endsection
