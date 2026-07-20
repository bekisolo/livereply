@extends('livereply.layouts.app')
@section('title', 'Edit Auto-Reply Rule')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('campaigns.auto-replies.index', $campaign) }}" class="text-sm text-indigo-600 hover:text-indigo-500">&larr; Back to Auto-Reply Rules</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Edit Auto-Reply Rule</h1>
        <p class="text-sm text-gray-500 mt-1">Campaign: {{ $campaign->name }}</p>
    </div>

    <form action="{{ route('campaigns.auto-replies.update', [$campaign, $autoReply]) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Rule Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $autoReply->name) }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="trigger_type" class="block text-sm font-medium text-gray-700 mb-1">Trigger Type</label>
            <select name="trigger_type" id="trigger_type" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="keyword" {{ old('trigger_type', $autoReply->trigger_type) === 'keyword' ? 'selected' : '' }}>Keyword Match</option>
                <option value="sentiment" {{ old('trigger_type', $autoReply->trigger_type) === 'sentiment' ? 'selected' : '' }}>Sentiment Match</option>
                <option value="intent" {{ old('trigger_type', $autoReply->trigger_type) === 'intent' ? 'selected' : '' }}>Intent Score</option>
                <option value="all" {{ old('trigger_type', $autoReply->trigger_type) === 'all' ? 'selected' : '' }}>All Comments</option>
            </select>
            @error('trigger_type')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Reply Templates</label>
            <p class="text-xs text-gray-500 mb-2">One reply template per line. One will be randomly selected.</p>
            <textarea name="reply_templates[]" rows="4" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ implode("\n", old('reply_templates', $autoReply->reply_templates ?? [])) }}</textarea>
            @error('reply_templates')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label for="delay_seconds" class="block text-sm font-medium text-gray-700 mb-1">Delay (seconds)</label>
                <input type="number" name="delay_seconds" id="delay_seconds" value="{{ old('delay_seconds', $autoReply->delay_seconds) }}" min="0" max="3600" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('delay_seconds')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                <input type="number" name="priority" id="priority" value="{{ old('priority', $autoReply->priority) }}" min="0" max="999" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('priority')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="max_replies_per_hour" class="block text-sm font-medium text-gray-700 mb-1">Max/Hour</label>
                <input type="number" name="max_replies_per_hour" id="max_replies_per_hour" value="{{ old('max_replies_per_hour', $autoReply->max_replies_per_hour) }}" min="1" max="1000" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('max_replies_per_hour')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <label class="flex items-center gap-3">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $autoReply->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
            <span class="text-sm font-medium text-gray-700">Active</span>
        </label>

        <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">Update Rule</button>
            <a href="{{ route('campaigns.auto-replies.index', $campaign) }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</a>
        </div>
    </form>
</div>
@endsection
