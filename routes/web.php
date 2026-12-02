<?php

use App\Http\Controllers\CommunityController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/components', function () {
    return view('components');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profile/history', [HistoryController::class, 'index'])->name('profile.history');

});


Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/donate', [DonateController::class, 'index'])->name('donate');
Route::post('/donate/store', [DonateController::class, 'store'])->name('donate.store');

Route::get('/community', [CommunityController::class, 'index'])->name('community');
Route::post('/community/join', [CommunityController::class, 'join'])->name('community.join');
require __DIR__ . '/auth.php';
