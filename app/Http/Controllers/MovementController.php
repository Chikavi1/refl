<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Affiliate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovementController extends Controller
{
    public function index()
    {
        $query = Movement::with(['affiliate', 'purchase']);

        if (auth()->user()->role !== 'admin') {
            // For non-admin users, only show movements of their affiliates
            $affiliateIds = Affiliate::where('user_id', auth()->id())->pluck('id');
            $query->whereIn('affiliate_id', $affiliateIds);
        }

        $movements = $query->latest()->paginate(15);

        return view('movements.index', compact('movements'));
    }
}
