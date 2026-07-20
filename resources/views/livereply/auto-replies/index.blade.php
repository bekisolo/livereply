@extends('livereply.layouts.app')
@section('title', 'Auto-Replies - ' . $campaign->name)

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('campaigns.show', $campaign) }}" class="text-sm text-indigo-600 hover:text-indigo-500">&larr; Back to {{ $campaign->name }}</a>
        <div class="flex items-center justify-between mt-2">
            <h1 class="text-2xl font-bold text-gray-900">Auto-Reply Rules</h1>
            <a href="{{ route('campaigns.auto-replies.create', $campaign) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Rule
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trigger</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delay</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Priority</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sent</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($rules as $rule)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $rule->name }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">{{ ucfirst($rule->trigger_type) }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $rule->delay_seconds }}s</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $rule->priority }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $rule->total_replies_sent }}</td>
                            <td class="px-6 py-4">
                                @if($rule->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Active</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('campaigns.auto-replies.toggle', [$campaign, $rule]) }}" method="POST" class="inline mr-2">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="text-sm {{ $rule->is_active ? 'text-amber-600 hover:text-amber-500' : 'text-emerald-600 hover:text-emerald-500' }}">{{ $rule->is_active ? 'Deactivate' : 'Activate' }}</button>
                                </form>
                                <a href="{{ route('campaigns.auto-replies.edit', [$campaign, $rule]) }}" class="text-sm text-indigo-600 hover:text-indigo-500 mr-3">Edit</a>
                                <form action="{{ route('campaigns.auto-replies.destroy', [$campaign, $rule]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this rule?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-500">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <p class="text-gray-500 mb-4">No auto-reply rules yet.</p>
                                <a href="{{ route('campaigns.auto-replies.create', $campaign) }}" class="text-indigo-600 hover:text-indigo-500 font-medium">Create your first rule &rarr;</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $rules->links() }}</div>
</div>
@endsection
