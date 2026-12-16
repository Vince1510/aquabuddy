<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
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

        return view('profile.subscription', compact('subscriptions'));
    }

    public function confirmCancellation(Donation $donation): View
    {
        $this->ensureCurrentUserOwnsMonthlyDonation($donation);

        abort_if($donation->subscription_status === 'cancelled', 404);

        return view('profile.subscription-cancel', compact('donation'));
    }

    public function cancel(Donation $donation): RedirectResponse
    {
        $this->ensureCurrentUserOwnsMonthlyDonation($donation);

        $donation->update(['subscription_status' => 'cancelled']);

        return redirect()
            ->route('profile.subscription')
            ->with('status', 'subscription-cancelled');
    }

    private function ensureCurrentUserOwnsMonthlyDonation(Donation $donation): void
    {
        abort_unless(
            $donation->user_id === Auth::id() && $donation->monthly,
            404,
        );
    }
}
