<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Community;
use App\Models\Donation;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OceanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $user = Auth::user();

        $animals = collect();

        if ($user !== null) {
            $donationsForUser = fn(Builder $query): Builder => $query->where('user_id', $user->getKey());

            $animals = Animal::query()
                ->whereHas('donations', $donationsForUser)
                ->withCount(['donations as quantity' => $donationsForUser])
                ->get();
        }

        return view('ocean', [
            'animals' => $animals,
        ]);
    }

    public function community(Request $request): View
    {
        $communityId = $request->route('id');

        $community = Community::where('id', $communityId)->firstOrFail();

        $donationsForCommunity = fn(Builder $query): Builder =>
        $query->where('community_id', $communityId);

        $animals = Animal::query()
            ->whereHas('donations', $donationsForCommunity)
            ->withCount(['donations as quantity' => $donationsForCommunity])
            ->get();

        return view('ocean', compact('animals', 'community'));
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
