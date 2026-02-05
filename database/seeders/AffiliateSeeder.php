<?php

namespace Database\Seeders;

use App\Models\Affiliate;
use App\Models\Business;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Database\Seeder;

class AffiliateSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'affiliate')->first();
        $business = Business::first();
        $campaign = Campaign::first();

        Affiliate::create([
            'user_id' => $user->id,
            'business_id' => $business->id,
            'campaign_id' => $campaign->id,
            'code' => 'CODE123',
            'commission_type' => 'percentage',
            'commission_value' => 10,
            'is_active' => true,
        ]);
    }
}
