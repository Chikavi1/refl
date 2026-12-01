<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AffiliateMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AffiliateMovementController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'affiliate_id' => 'required|exists:affiliates,id',
            'purchase_id' => 'nullable|exists:purchases,id',
            'type' => 'required|in:commission,withdrawal,adjustment',
            'amount' => 'required|numeric|min:0.01',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Get the latest balance for the affiliate
        $lastMovement = AffiliateMovement::where('affiliate_id', $request->affiliate_id)
            ->latest()
            ->first();

        $balanceAfter = $lastMovement ? $lastMovement->balance_after : 0;

        // Calculate new balance based on movement type
        if (in_array($request->type, ['commission', 'adjustment'])) {
            $balanceAfter += $request->amount;
        } else {
            $balanceAfter -= $request->amount;
        }

        // Create the movement
        $movement = AffiliateMovement::create([
            'affiliate_id' => $request->affiliate_id,
            'purchase_id' => $request->purchase_id,
            'type' => $request->type,
            'amount' => $request->amount,
            'balance_after' => $balanceAfter,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Movement created successfully',
            'data' => $movement
        ], 201);
    }

    /**
     * Get the current balance for an affiliate.
     *
     * @param int $affiliateId
     * @return \Illuminate\Http\Response
     */
    public function getBalance($affiliateId)
    {
        $lastMovement = AffiliateMovement::where('affiliate_id', $affiliateId)
            ->latest()
            ->first();

        $balance = $lastMovement ? $lastMovement->balance_after : 0;

        return response()->json([
            'success' => true,
            'balance' => $balance
        ]);
    }
}
