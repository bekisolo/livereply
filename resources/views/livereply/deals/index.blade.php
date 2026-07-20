@extends('livereply.layouts.app')
@section('title', 'Deals')

@php
$stageNames = [
    'lead_inbox' => 'Lead Inbox',
    'qualified' => 'Qualified',
    'demo_scheduled' => 'Demo Scheduled',
    'proposal' => 'Proposal',
    'negotiation' => 'Negotiation',
    'won' => 'Won',
    'lost' => 'Lost',
];
$stageColors = [
    'lead_inbox' => 'border-l-blue-400 bg-blue-50',
    'qualified' => 'border-l-indigo-400 bg-indigo-50',
    'demo_scheduled' => 'border-l-purple-400 bg-purple-50',
    'proposal' => 'border-l-amber-400 bg-amber-50',
    'negotiation' => 'border-l-orange-400 bg-orange-50',
    'won' => 'border-l-emerald-400 bg-emerald-50',
    'lost' => 'border-l-gray-400 bg-gray-50',
];
$stageTextColors = [
    'lead_inbox' => 'text-blue-700',
    'qualified' => 'text-indigo-700',
    'demo_scheduled' => 'text-purple-700',
    'proposal' => 'text-amber-700',
    'negotiation' => 'text-orange-700',
    'won' => 'text-emerald-700',
    'lost' => 'text-gray-700',
];
@endphp

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Deals Pipeline</h1>
        <a href="{{ route('deals.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Deal
        </a>
    </div>

    <div class="flex gap-2 mb-6">
        <a href="{{ route('deals.index') }}" class="px-3 py-1.5 text-sm rounded-lg {{ !request('stage') ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">All</a>
        @foreach($stages as $s)
            <a href="{{ route('deals.index', ['stage' => $s]) }}" class="px-3 py-1.5 text-sm rounded-lg {{ request('stage') === $s ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">{{ $stageNames[$s] ?? ucfirst($s) }} ({{ $dealsByStage[$s]->count ?? 0 }})</a>
        @endforeach
    </div>

    <div class="overflow-x-auto">
        <div class="flex gap-4" style="min-width: max-content;">
            @foreach($stages as $stage)
                <div class="w-72 shrink-0">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-4 py-3 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold {{ $stageTextColors[$stage] ?? 'text-gray-700' }}">{{ $stageNames[$stage] ?? ucfirst(str_replace('_', ' ', $stage)) }}</h3>
                                <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">{{ $dealsByStage[$stage]->count ?? 0 }}</span>
                            </div>
                            @if(($dealsByStage[$stage]->total_value ?? 0) > 0)
                                <p class="text-xs text-gray-500 mt-1">{{ number_format($dealsByStage[$stage]->total_value ?? 0, 2) }} USD</p>
                            @endif
                        </div>
                        <div class="p-3 space-y-3 min-h-[200px]">
                            @forelse($deals->where('stage', $stage) as $deal)
                                <div class="p-3 bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow transition cursor-pointer {{ $stageColors[$stage] ?? '' }}">
                                    <a href="{{ route('deals.show', $deal) }}" class="block">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $deal->title }}</h4>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">{{ number_format($deal->value, 2) }} {{ $deal->currency }}</p>
                                        <div class="flex items-center justify-between mt-2">
                                            <span class="text-xs text-gray-500">{{ $deal->contact?->name ?? 'No contact' }}</span>
                                            <span class="text-xs font-medium text-gray-600">{{ $deal->probability }}%</span>
                                        </div>
                                    </a>
                                </div>
                            @empty
                                <p class="text-xs text-gray-400 text-center py-4">No deals in this stage.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">All Deals</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Value</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stage</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Probability</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($deals as $deal)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $deal->title }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $deal->contact?->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ number_format($deal->value, 2) }} {{ $deal->currency }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $stageNames[$deal->stage] ?? ucfirst(str_replace('_', ' ', $deal->stage)) }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">
                                    <div class="w-16 bg-gray-200 rounded-full h-1.5">
                                        <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ $deal->probability }}%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $deal->probability }}%</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('deals.show', $deal) }}" class="text-sm text-indigo-600 hover:text-indigo-500 mr-3">View</a>
                                <form action="{{ route('deals.destroy', $deal) }}" method="POST" class="inline" onsubmit="return confirm('Delete this deal?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-500">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">No deals found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $deals->links() }}</div>
    </div>
</div>
@endsection
