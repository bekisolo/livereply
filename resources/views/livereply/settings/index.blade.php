@extends('livereply.layouts.app')
@section('title', 'Settings')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Settings</h1>

    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Profile</h2>
            <form action="{{ route('settings.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">Update Profile</button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Platform Connections</h2>
            @if($platformConnections->count() > 0)
                <div class="space-y-3">
                    @foreach($platformConnections as $conn)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                    <span class="text-sm font-bold text-indigo-600">{{ substr($conn->platform?->name ?? 'NA', 0, 2) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $conn->account_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $conn->platform?->name }} @if($conn->is_active)&middot; Active@endif</p>
                                </div>
                            </div>
                            <form action="{{ route('settings.platforms.destroy', $conn) }}" method="POST" onsubmit="return confirm('Disconnect this platform?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:text-red-500">Disconnect</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 py-4">No platforms connected yet.</p>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Notification Preferences</h2>
            <form action="{{ route('settings.notifications.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    @php
                        $eventTypes = ['new_comment', 'high_intent_comment', 'reply_failed', 'campaign_completed', 'weekly_digest'];
                        $channels = ['email', 'dashboard'];
                        $eventLabels = [
                            'new_comment' => 'New Comment Received',
                            'high_intent_comment' => 'High Intent Comment Detected',
                            'reply_failed' => 'Auto-Reply Failed',
                            'campaign_completed' => 'Campaign Completed',
                            'weekly_digest' => 'Weekly Digest',
                        ];
                    @endphp

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Event</th>
                                    @foreach($channels as $channel)
                                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">{{ ucfirst($channel) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($eventTypes as $eventType)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $eventLabels[$eventType] ?? ucfirst(str_replace('_', ' ', $eventType)) }}</td>
                                        @foreach($channels as $channel)
                                            @php
                                                $pref = $notificationPreferences->get($eventType)?->firstWhere('channel', $channel);
                                            @endphp
                                            <td class="px-4 py-3 text-center">
                                                <input type="hidden" name="preferences[{{ $eventType }}_{{ $channel }}][event_type]" value="{{ $eventType }}">
                                                <input type="hidden" name="preferences[{{ $eventType }}_{{ $channel }}][channel]" value="{{ $channel }}">
                                                <input type="checkbox" name="preferences[{{ $eventType }}_{{ $channel }}][is_active]" value="1" {{ $pref?->is_active ?? true ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <button type="submit" class="mt-4 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">Save Preferences</button>
            </form>
        </div>
    </div>
</div>
@endsection
