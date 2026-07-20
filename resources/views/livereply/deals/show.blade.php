@extends('livereply.layouts.app')
@section('title', $deal->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('deals.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">&larr; Back to Deals</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $deal->title }}</h1>
                <p class="text-sm text-gray-500 mt-1">Contact: <a href="{{ route('contacts.show', $deal->contact) }}" class="text-indigo-600 hover:text-indigo-500">{{ $deal->contact?->name ?? 'N/A' }}</a></p>
            </div>
            <a href="{{ route('deals.edit', $deal) }}" class="px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition">Edit</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Value</p>
            <p class="text-xl font-bold text-gray-900 mt-1">{{ number_format($deal->value, 2) }} {{ $deal->currency }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Stage</p>
            <p class="text-xl font-bold text-gray-900 mt-1">{{ ucfirst(str_replace('_', ' ', $deal->stage)) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Probability</p>
            <div class="flex items-center gap-2 mt-1">
                <div class="flex-1 bg-gray-200 rounded-full h-2.5">
                    <div class="bg-indigo-600 h-2.5 rounded-full" style="width: {{ $deal->probability }}%"></div>
                </div>
                <span class="text-lg font-bold text-gray-900">{{ $deal->probability }}%</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Update Stage</h2>
        <form action="{{ route('deals.stage.update', $deal) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="flex items-center gap-3">
                <select name="stage" required class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach($stages as $s)
                        <option value="{{ $s }}" {{ $deal->stage === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">Update</button>
            </div>
        </form>
    </div>

    @if($deal->campaign)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Campaign</h2>
            <p class="text-sm text-gray-700">{{ $deal->campaign->name }}</p>
        </div>
    @endif

    @if($deal->notes)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mt-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Notes</h2>
            <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $deal->notes }}</p>
        </div>
    @endif
</div>
@endsection
