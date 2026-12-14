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
    public function dateToYear(string $date)
    {
        return date('Y', strtotime($date));
    }

    public function overview(Request $request)
    {
        $dates = Donation::where('user_id', Auth::id())->get();
        $datesArray = $dates->toArray();
        $years = array_map(
            fn(array $date): string => $this->dateToYear($date['created_at']),
            $datesArray
        );
        $years = array_values(array_unique($years));

        $selectedYear = $request->query('year');
        $donations = null;

        if (isset($selectedYear)) {
            $donations = Donation::query()
                ->where('user_id', Auth::id())
                ->whereYear('created_at', $selectedYear)
                ->get();
        }

        return view('overview', compact('years', 'donations'));
    }
}
