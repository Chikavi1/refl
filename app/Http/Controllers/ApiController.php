<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiController extends Controller
{
  public function movements(Request $request)
  {
    // Handle GET request
    if ($request->isMethod('get')) {
      return response()->json([
        'message' => 'API movimientos funcionando perfectamente'
      ]);
    }

    // Handle POST request for commission movement
    $request->validate([
      'affiliate_id' => 'required|exists:affiliates,id',
      'amount' => 'required|numeric|min:0.01',
      'description' => 'nullable|string|max:255',
    ]);

    // Start transaction to ensure data consistency
    return \DB::transaction(function () use ($request) {
      // Get the affiliate
      $affiliate = \App\Models\Affiliate::findOrFail($request->affiliate_id);

      // Calculate new balance
      $newBalance = $affiliate->balance + $request->amount;

      // Create the movement
      $movement = new \App\Models\Movement([
        'affiliate_id' => $affiliate->id,
        'type' => 'commission',
        'amount' => $request->amount,
        'balance_after' => $newBalance,
      ]);

      // Save the movement
      $movement->save();

      // Update affiliate's balance
      $affiliate->balance = $newBalance;
      $affiliate->save();

      return response()->json([
        'message' => 'Movimiento de comisión creado exitosamente',
        'data' => $movement->load('affiliate')
      ], 201);
    });
  }
}
