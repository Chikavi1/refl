<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Purchase;
use App\Models\Affiliate;
use App\Models\AffiliateMovement;

class PurchaseController extends Controller
{
    public function index()
    {
        return Purchase::with('affiliate.user')->latest()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'affiliate_code' => 'nullable|string',
            'external_id' => 'required|string|unique:purchases,external_id',
            'amount' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($data) {

            $affiliate = Affiliate::where('code', $data['affiliate_code'])->first();

            $commission = $affiliate
                ? ($affiliate->commission_type === 'percentage'
                    ? $data['amount'] * ($affiliate->commission_value / 100)
                    : $affiliate->commission_value)
                : 0;

            $purchase = Purchase::create([
                'business_id' => $data['business_id'],
                'affiliate_id' => $affiliate?->id,
                'external_id' => $data['external_id'],
                'amount' => $data['amount'],
                'commission_amount' => $commission,
                'status' => 'approved',
            ]);

            if ($affiliate && $commission > 0) {
                $lastBalance = $affiliate->balance;

                AffiliateMovement::create([
                    'affiliate_id' => $affiliate->id,
                    'purchase_id' => $purchase->id,
                    'type' => 'commission',
                    'amount' => $commission,
                    'balance_after' => $lastBalance + $commission,
                ]);
            }

            return $purchase;
        });
    }
}
