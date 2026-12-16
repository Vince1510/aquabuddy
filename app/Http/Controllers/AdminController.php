<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\User;
use App\Notifications\CommunityApproved;

class AdminController extends Controller
{
    public function index()
    {
        if (auth()->check() && auth()->user()->role === 0) {
            return redirect()->route('home');
        }

        $communities = Community::all();

        return view('admin', compact('communities'));
    }

    public function approve(string $id)
    {
        if (auth()->check() && auth()->user()->role === 0) {
            return redirect()->route('home');
        }

        $community = Community::where('id', $id)->firstOrFail();
        $wasPending = ! $community->is_reviewed;
        $community->is_reviewed = true;
        $community->save();

        if ($wasPending) {
            User::query()->findOrFail($community->user_id)->notify(
                new CommunityApproved((int) $community->getKey(), $community->name),
            );
        }

        return redirect()->route('admin');
    }

    public function ban(string $id)
    {
        if (auth()->check() && auth()->user()->role === 0) {
            return redirect()->route('home');
        }

        $community = Community::where('id', $id)->firstOrFail();
        $community->is_reviewed = false;
        $community->save();

        return redirect()->route('admin');
    }

    public function delete(string $id)
    {
        if (auth()->check() && auth()->user()->role === 0) {
            return redirect()->route('home');
        }

        $community = Community::where('id', $id)->firstOrFail();
        $community->delete();

        return redirect()->route('admin');
    }
}
