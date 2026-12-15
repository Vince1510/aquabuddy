<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(): View
    {
        $subscriptions = Donation::query()
            ->whereBelongsTo(Auth::user())
            ->where('monthly', true)
            ->latest()
            ->get();

        $subscription = $subscriptions->first();

        $status = $subscription?->subscription_status === 'paused'
            ? 'paused'
            : 'active';

        $nextDebitDate = $subscription !== null && $status === 'active'
            ? $subscription->created_at->copy()->addMonth()
            : null;

        return view('profile.subscription', compact(
            'subscription',
            'subscriptions',
            'status',
            'nextDebitDate',
        ));
    }
}
