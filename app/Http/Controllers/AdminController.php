<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Donation;
use Illuminate\Http\Request;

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
        $community->is_reviewed = true;
        $community->save();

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
        $donationsBelongingToCommunity = Donation::where('community_id', $community->id)->get();

        if ($donationsBelongingToCommunity->isEmpty()) {
            return redirect()->route('admin');
        }
        $community->delete();


        return redirect()->route('admin');
    }
}
