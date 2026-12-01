<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\Api\AffiliateMovementController;
use App\Http\Middleware\VerifyApiToken;

// API v1 (Sanctum)
Route::match(['get', 'post'], '/v1/movements', [ApiController::class, 'movements'])->middleware('auth:sanctum');

Route::get('/v1/test', function () {
    return response()->json(['message' => 'API funcionando perfectamente']);
});

Route::get('/v1/get-token', function () {
    $user = \App\Models\User::first();
    return response()->json([
        'token' => $user->createToken('clean-token')->plainTextToken
    ]);
});

// Affiliate movements (API token)
Route::get('/affiliates/{affiliateId}/balance', [AffiliateMovementController::class, 'getBalance']);

Route::middleware([VerifyApiToken::class])->group(function () {
    Route::post('/affiliate-movements', [AffiliateMovementController::class, 'store']);
});
