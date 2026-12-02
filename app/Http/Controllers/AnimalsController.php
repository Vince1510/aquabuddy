<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnimalsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $donationTotal = (float) Auth::user()->donations()->sum('amount');
        $remainingAmountInCents = (int) round($donationTotal * 100);
        $animals = Animal::query()
            ->where('value', '>', 0)
            ->orderByDesc('value')
            ->orderBy('id')
            ->get();

        foreach ($animals as $animal) {
            $fishValueInCents = (int) $animal->value * 100;
            $animal->quantity = intdiv($remainingAmountInCents, $fishValueInCents);
            $remainingAmountInCents %= $fishValueInCents;
        }

        $unallocatedAmount = $remainingAmountInCents / 100;

        return view('animals', compact('donationTotal', 'animals', 'unallocatedAmount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
