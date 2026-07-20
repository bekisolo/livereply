@extends('livereply.layouts.app')
@section('title', 'Subscription')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Subscription</h1>
        @if($currentPlan)
            <p class="text-sm text-gray-500 mt-1">Current plan: <strong>{{ $plans[$currentPlan->plan]['name'] ?? ucfirst($currentPlan->plan) }}</strong> &middot; {{ ucfirst($currentPlan->status) }}</p>
        @else
            <p class="text-sm text-gray-500 mt-1">No active subscription. Choose a plan below.</p>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($plans as $key => $plan)
            <div class="bg-white rounded-xl shadow-sm border-2 {{ $currentPlan && $currentPlan->plan === $key ? 'border-indigo-500' : 'border-gray-200' }} p-6 flex flex-col">
                @if($currentPlan && $currentPlan->plan === $key)
                    <span class="inline-flex self-start items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 mb-3">Current Plan</span>
                @endif
                <h2 class="text-xl font-bold text-gray-900">{{ $plan['name'] }}</h2>
                <div class="mt-3 flex items-baseline">
                    <span class="text-4xl font-extrabold text-gray-900">${{ $plan['price'] }}</span>
                    <span class="ml-1 text-sm text-gray-500">/{{ $plan['interval'] }}</span>
                </div>
                <ul class="mt-6 space-y-3 flex-1">
                    @foreach($plan['features'] as $feature)
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-sm text-gray-600">{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
                @if(!$currentPlan || $currentPlan->plan !== $key)
                    <form action="{{ route('subscription.select-plan') }}" method="POST" class="mt-6">
                        @csrf
                        <input type="hidden" name="plan" value="{{ $key }}">
                        <button type="submit" class="w-full py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                            {{ $currentPlan ? 'Switch to ' . $plan['name'] : 'Choose ' . $plan['name'] }}
                        </button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>

    @if($currentPlan && $currentPlan->status === 'active')
        <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Billing Details</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <dt class="text-sm text-gray-500">Plan</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $plans[$currentPlan->plan]['name'] ?? ucfirst($currentPlan->plan) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Status</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ ucfirst($currentPlan->status) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Period Start</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $currentPlan->current_period_start?->format('M j, Y') ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Period End</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $currentPlan->current_period_end?->format('M j, Y') ?? 'N/A' }}</dd>
                </div>
            </dl>
            <div class="mt-6 pt-4 border-t border-gray-200">
                <form action="{{ route('subscription.cancel') }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel your subscription?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition">Cancel Subscription</button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
