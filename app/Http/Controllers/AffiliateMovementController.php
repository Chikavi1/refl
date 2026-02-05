<?php

namespace App\Http\Controllers;

use App\Models\Affiliate;
use App\Models\AffiliateMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AffiliateMovementController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'affiliate_id' => 'required|exists:affiliates,id',
            'amount' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($data) {

            $affiliate = Affiliate::findOrFail($data['affiliate_id']);
            $currentBalance = $affiliate->balance;

            if ($data['amount'] > $currentBalance) {
                abort(422, 'Balance insuficiente');
            }

            return AffiliateMovement::create([
                'affiliate_id' => $affiliate->id,
                'type' => 'payout',
                'amount' => -$data['amount'],
                'balance_after' => $currentBalance - $data['amount'],
            ]);
        });
    }
}
