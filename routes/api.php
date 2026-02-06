<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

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
