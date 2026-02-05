<?php


namespace Database\Seeders;

use App\Models\Affiliate;
use App\Models\AffiliateMovement;
use Illuminate\Database\Seeder;

class PayoutSeeder extends Seeder
{
    public function run(): void
    {
        $affiliate = Affiliate::first();
        $currentBalance = $affiliate->balance;

        AffiliateMovement::create([
            'affiliate_id' => $affiliate->id,
            'type' => 'payout',
            'amount' => -50,
            'balance_after' => $currentBalance - 50,
        ]);
    }
}
