<?php

namespace App\Http\Controllers;


use App\Models\Donation;

class HistoryController extends controller

{
    public function index()
    {
        $donations = Donation::where('user_id', auth()->id())->get();
        return view('profile.history', compact('donations'));
    }
}
