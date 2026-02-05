<?php


namespace Database\Seeders;

use App\Models\Affiliate;
use App\Models\AffiliateMovement;
use App\Models\Purchase;
use Illuminate\Database\Seeder;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        $affiliate = Affiliate::first();
        $balance = 0;

        for ($i = 1; $i <= 3; $i++) {

            $amount = 100 * $i;
            $commission = $amount * 0.10;

            $purchase = Purchase::create([
                'business_id' => $affiliate->business_id,
                'affiliate_id' => $affiliate->id,
                'external_id' => 'ORDER-' . $i,
                'amount' => $amount,
                'commission_amount' => $commission,
                'status' => 'approved',
            ]);

            $balance += $commission;

            AffiliateMovement::create([
                'affiliate_id' => $affiliate->id,
                'purchase_id' => $purchase->id,
                'type' => 'commission',
                'amount' => $commission,
                'balance_after' => $balance,
            ]);
        }
    }
}
