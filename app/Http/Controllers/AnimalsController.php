<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\CommunityUser;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnimalsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $user = Auth::user();

        // Haal alle dieren op en tel per dier het aantal donaties van de ingelogde gebruiker.
        // Elk dier krijgt hierdoor een 'quantity'-attribuut met het aantal donatieregels (of 0).
        // Let op: withCount telt het aantal records, niet de som van een eventuele aantal- of bedragkolom.
        $animals = Animal::query()
            ->withCount(['donations as quantity' => fn(Builder $query) => $query->where('user_id', $user->id)])
            ->get();


        //        $donationTotal = (float)Auth::user()->donations()->sum('amount');
        //        $animals = Animal::earnedForDonationTotal($donationTotal);

        $Communities = CommunityUser::with('community')
            ->where('user_id', auth()->id())
            ->get();

        return view('animals', compact('animals', 'user', 'Communities'));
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