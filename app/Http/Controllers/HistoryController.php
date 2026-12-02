<?php

namespace App\Http\Controllers;


use App\Models\Donation;

class HistoryController extends controller

{
    public function index()
    {
        $donations = Donation::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
        $totalDonation = $donations->sum('amount');

        return view('profile.history', compact('donations', 'totalDonation'));
    }

   
}
