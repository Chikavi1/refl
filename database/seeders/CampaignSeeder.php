<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Campaign;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        $business = Business::first();

        Campaign::create([
            'business_id' => $business->id,
            'name' => 'Default Campaign',
            'slug' => 'default-campaign',
            'description' => 'Default campaign for affiliates',
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addYear(),
            'conversion_type' => 'sale',
            'commission_type' => 'percentage',
            'commission_value' => 10.00,
            'commission_scope' => 'first_payment',
            'cookie_duration_days' => 30,
            'attribution_model' => 'last_click',
            'approval_required' => false,
            'visibility' => 'public',
        ]);
    }
}
