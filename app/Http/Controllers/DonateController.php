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
        $progressPercentage = $id !== null ? min(($community->progress / $community->goal) * 100, 100) : null;

        return view('donate', compact('community', 'progressPercentage'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:0|max_digits:10,2',
            'duration' => 'required',
        ]);

        $userId = auth()->id();

        DB::transaction(function () use ($request, $userId): void {
            $donation = new Donation;
            $donation->amount = $request->amount;
            $donation->user_id = $userId;
            $donation->monthly = $userId !== null && $request->duration === 'monthly';
            $donation->save();

            $animal = Animal::query()
                ->where('value', '<=', $donation->amount)
                ->orderByDesc('value')
                ->orderBy('id')
                ->first();

            if ($animal !== null) {
                $donation->animals()->attach($animal->getKey());
            }
        });

        return redirect('/donate');
    }
}
