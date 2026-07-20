<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    const PLANS = [
        'starter' => [
            'name' => 'Starter',
            'price' => 29,
            'currency' => 'USD',
            'interval' => 'month',
            'features' => [
                'Up to 5 campaigns',
                '1,000 comments/month',
                'Basic auto-reply rules',
                'Email support',
                '1 platform connection',
            ],
        ],
        'pro' => [
            'name' => 'Pro',
            'price' => 79,
            'currency' => 'USD',
            'interval' => 'month',
            'features' => [
                'Up to 25 campaigns',
                '10,000 comments/month',
                'Advanced auto-reply rules',
                'Priority email & chat support',
                '5 platform connections',
                'Sentiment analysis',
                'Custom reply templates',
            ],
        ],
        'enterprise' => [
            'name' => 'Enterprise',
            'price' => 199,
            'currency' => 'USD',
            'interval' => 'month',
            'features' => [
                'Unlimited campaigns',
                '100,000 comments/month',
                'AI-powered auto-replies',
                'Dedicated account manager',
                'Unlimited platform connections',
                'Advanced analytics & reports',
                'Custom integrations',
                'SLA guarantee',
            ],
        ],
    ];

    public function index(): View
    {
        $currentPlan = Auth::user()->tenant?->subscriptions()->latest()->first();
        $plans = self::PLANS;

        return view('livereply.subscription.index', compact('plans', 'currentPlan'));
    }

    public function selectPlan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'in:starter,pro,enterprise'],
        ]);

        $tenant = Auth::user()->tenant;
        $tenant->subscriptions()->update(['status' => 'cancelled', 'cancelled_at' => now()]);
        $tenant->subscriptions()->create([
            'plan' => $validated['plan'],
            'status' => 'active',
            'current_period_start' => now(),
            'current_period_end' => now()->addMonth(),
        ]);

        return redirect()->route('subscription.index')->with('success', 'Subscribed to ' . self::PLANS[$validated['plan']]['name'] . ' plan.');
    }

    public function cancel(): RedirectResponse
    {
        $tenant = Auth::user()->tenant;
        $subscription = $tenant->subscriptions()->where('status', 'active')->latest()->first();

        if ($subscription) {
            $subscription->update(['status' => 'cancelled', 'cancelled_at' => now()]);
        }

        return redirect()->route('subscription.index')->with('success', 'Subscription cancelled.');
    }
}
