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
        $userId = Auth::id();
        $animals = Animal::query()
            ->whereHas('donations', function (Builder $query) use ($userId): void {
                $query->where('user_id', $userId);
            })
            ->withCount(['donations as quantity' => function (Builder $query) use ($userId): void {
                $query->where('user_id', $userId);
            }])
            ->get();

        $Communities = CommunityUser::with('community')
            ->where('user_id', $userId)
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
