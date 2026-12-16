<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnimalsController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\OceanController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/components', function () {
    return view('components');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/account', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/account', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/account', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/account/history', [HistoryController::class, 'index'])->name('profile.history');
    Route::get('/account/subscription', [SubscriptionController::class, 'index'])->name('profile.subscription');
    Route::get('/account/subscription/{donation}/cancel', [SubscriptionController::class, 'confirmCancellation'])
        ->name('profile.subscription.cancel.confirm');
    Route::post('/account/subscription/{donation}/cancel', [SubscriptionController::class, 'cancel'])
        ->name('profile.subscription.cancel');
});

Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/donate', [DonateController::class, 'index'])->name('donate');
Route::get('/donate/success', [DonateController::class, 'success'])->name('donate.success');
Route::post('/donate/store', [DonateController::class, 'store'])->name('donate.store');

Route::get('/ocean', [OceanController::class, 'index'])->name('ocean');
Route::get('/profile', [AnimalsController::class, 'index'])->middleware('auth')->name('animals');

Route::get('/community/{id}/posts', [PostController::class, 'index'])->name('community.posts');
Route::get('/community/{id}/posts/create', [PostController::class, 'create'])->name('community.posts.create');
Route::post('/community/{id}/posts/store', [PostController::class, 'store'])->name('posts.store');
Route::get('/community/{id}/posts/{postId}', [PostController::class, 'show'])->name('community.posts.show');
Route::delete('/community/{id}/posts/{postId}/delete', [PostController::class, 'destroy'])->name('community.posts.delete');

require __DIR__.'/auth.php';
Route::get('/community', [CommunityController::class, 'index'])->name('community');
Route::get('/community/search', [CommunityController::class, 'search'])->name('community.search');
Route::get('/community/create', [CommunityController::class, 'create'])->name('community.create');
Route::post('/community/store', [CommunityController::class, 'store'])->name('community.store');

Route::post('/community/join', [CommunityController::class, 'join'])->name('community.join');
Route::get('/community/{id}', [CommunityController::class, 'show'])->name('community.show');
Route::get('/community/{id}/ocean', [OceanController::class, 'community'])->name('community.ocean');
Route::get('/community/{id?}/donate', [DonateController::class, 'index'])->name('community.donate');
Route::get('/community/{id?}/{referred}', [CommunityController::class, 'show'])->name('community.referred');

require __DIR__.'/auth.php';

Route::get('/receipt/{id}', [ReceiptController::class, 'index'])->name('receipt');
Route::get('account/overview/{year?}', [ReceiptController::class, 'overview'])->name('overview');

Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::get('/admin/{id}/review', [AdminController::class, 'approve'])->name('admin.approve');
Route::get('admin/{id}/ban', [AdminController::class, 'ban'])->name('admin.ban');
Route::get('admin/{id}/delete', [AdminController::class, 'delete'])->name('admin.delete');
