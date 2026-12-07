<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Community;
use Illuminate\Http\Request;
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

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0|max_digits:10,2',
            'duration' => 'required'
        ]);

        $monthly = false;
        if ($request->duration === 'monthly') {
            $monthly = true;
        }

        //guest id
        $user_id = null;
        if (auth()->check()) {
            $user_id = auth()->id();
        }

        $donation = new Donation();
        $donation->amount = $request->amount;
        $donation->user_id = $user_id;
        $donation->monthly = $monthly;
        $donation->save();


        return redirect('/donate');
    }
}
