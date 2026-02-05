<?php

namespace App\Http\Controllers;

use App\Models\Affiliate;
use App\Models\AffiliateMovement;
use App\Models\Business;
use App\Models\BusinessMovement;

class HomeController
{
   public function index(){
    $user = auth()->user();
    $affiliates = collect();
    $movements = collect();
    $stats = [];

    if ($user->role === 'admin') {
        // Admin view - show all affiliates and their movements
        $affiliates = Affiliate::with('user')
            ->latest()
            ->where('is_active', true)
            ->get();

        $movements = AffiliateMovement::with(['affiliate.user', 'purchase'])
            ->latest()
            ->limit(50) // Limit to recent 50 for performance
            ->get();

        $stats = [
            'total_earnings' => $movements->where('type', 'commission')->sum('amount'),
            'total_payouts' => abs($movements->where('type', 'payout')->sum('amount')),
            'active_referrals' => $affiliates->count(),
            'conversion_rate' => $affiliates->count() > 0 ?
                round(($affiliates->where('purchases_count', '>', 0)->count() / $affiliates->count()) * 100) : 0,
            'total_orders' => $movements->where('type', 'commission')->count(),
        ];
    }
    elseif ($user->role === 'business') {
        // Business view - show business's own data
        $business = $user->business;

        if ($business) {
            $movements = BusinessMovement::where('business_id', $business->id)
                ->with('purchase')
                ->latest()
                ->get();

            $stats = [
                'total_earnings' => $movements->where('type', 'commission')->sum('amount'),
                'total_payouts' => abs($movements->where('type', 'payout')->sum('amount')),
                'conversion_rate' => 10, // Placeholder, update with actual business logic
                'total_orders' => $movements->where('type', 'commission')->count(),
            ];
        }
    }
    else {
        // Regular user view - show user's own affiliate data
        $affiliate = $user->affiliate;

        if ($affiliate) {
            $affiliates = collect([$affiliate]);

            $movements = AffiliateMovement::where('affiliate_id', $affiliate->id)
                ->with('purchase')
                ->latest()
                ->get();

            $stats = [
                'total_earnings' => $movements->where('type', 'commission')->sum('amount'),
                'total_payouts' => abs($movements->where('type', 'payout')->sum('amount')),
                'conversion_rate' => $affiliate->purchases_count > 0 ?
                    round(($affiliate->purchases_count / $affiliate->visits_count) * 100, 2) : 0,
                'total_orders' => $affiliate->purchases_count,
            ];
        }
    }

    return view('dashboard', [
        'affiliates' => $affiliates,
        'movements' => $movements,
        'stats' => $stats,
        'referral_link' => $user->affiliate ? route('register', ['ref' => $user->affiliate->code]) : '',
    ]);
}
}
