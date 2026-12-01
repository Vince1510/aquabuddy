<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;

class DonateController extends Controller
{
    //
    public function index()
    {
        return view('donate');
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
