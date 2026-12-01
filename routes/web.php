<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AffiliateController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\AffiliateMovementController;
use App\Http\Controllers\CampaignController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [HomeController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Debug route - remove this after checking
Route::get('/debug/user', function() {
    return [
        'user' => auth()->user(),
        'is_admin' => auth()->user()->isAdmin(),
        'role' => auth()->user()->role
    ];
})->middleware('auth');


Route::middleware('auth')->group(function () {
    // User Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


        Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [\App\Http\Controllers\Admin\UserController::class, 'create'])->name('users.create');
        Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');


    // Affiliate Routes
    Route::get('affiliate/{code}', [AffiliateController::class, 'redirect'])->name('affiliate.redirect');
    Route::resource('affiliates', AffiliateController::class);

    // Business Routes
    Route::resource('businesses', BusinessController::class);
    Route::post('businesses/{business}/reviews', [BusinessController::class, 'storeReview'])->name('businesses.reviews.store');

    // Campaign Subscription Route
    Route::post('campaigns/{campaign}/subscribe', [CampaignController::class, 'subscribe'])->name('campaigns.subscribe');

    Route::get('purchases', [PurchaseController::class, 'index']);
    Route::post('purchases', [PurchaseController::class, 'store']);

    // Movements Routes
    Route::resource('movements', \App\Http\Controllers\MovementController::class)->only(['index']);

    Route::post('affiliate-payouts', [AffiliateMovementController::class, 'store']);

    Route::resource('campaigns', CampaignController::class);

});

require __DIR__.'/auth.php';
