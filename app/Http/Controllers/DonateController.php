<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Community;
use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DonateController extends Controller
{
    //
    public function index(?int $id = null): View
    {
        $community = $id !== null
            ? Community::with('users')->findOrFail($id)
            : null;
        $progressPercentage = $community !== null && $community->goal > 0
            ? min(max(($community->progress / $community->goal) * 100, 0), 100)
            : 0;

        return view('donate', compact('community', 'progressPercentage'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'duration' => 'required',
            'community' => 'nullable|integer|exists:communities,id',
        ]);

        $userId = auth()->id();
        $communityId = $validated['community'] ?? null;

        $animalId = DB::transaction(function () use ($validated, $userId, $communityId): ?int {
            $donation = new Donation;
            $donation->amount = $validated['amount'];
            $donation->user_id = $userId;
            $donation->community_id = $communityId;
            $donation->monthly = $userId !== null && $validated['duration'] === 'monthly';
            $donation->save();

            $animal = Animal::query()
                ->where('value', '<=', $donation->amount)
                ->orderByDesc('value')
                ->orderBy('id')
                ->first();

            $animalId = $animal === null ? null : (int) $animal->getKey();

            if ($animalId !== null) {
                $donation->animals()->attach($animalId);
            }

            if ($communityId !== null) {
                Community::query()
                    ->whereKey($communityId)
                    ->increment('progress', $validated['amount']);
            }

            return $animalId;
        });


        return redirect()
            ->route('donate.success')
            ->with([
                'donationAmount' => $validated['amount'],
                'animalId' => $animalId,
                'community' => $communityId,
            ]);
    }

    public function success(Request $request): View
    {
        $communityId = $request->session()->get('community');
        $community = $communityId === null
            ? null
            : $community = Community::whereKey($communityId)->firstOrFail();


        $amount = $request->session()->get('donationAmount');
        $animalId = $request->session()->get('animalId');
        $animal = $animalId === null
            ? null
            : Animal::query()->findOrFail($animalId);

        return view('donate-success', compact('amount', 'animal', 'community'));
    }
}
