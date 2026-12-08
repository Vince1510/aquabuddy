<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReceiptController extends Controller
{
    public function index(Request $request)
    {
        $id = $request->route('id');
        $donation = Donation::whereKey($id)->firstOrFail();
        abort_unless(Auth::check() && $donation->user_id === Auth::id(), 404);

        return view('receipt', compact('donation'));
    }
}
