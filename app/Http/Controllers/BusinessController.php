<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Models\Business;
use App\Models\BusinessReview;
use App\Models\Movement;
use App\Models\User;

class BusinessController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $businesses = Business::with('owner')->latest()->paginate(10);
        } else if ($user->role === 'business') {
            $businesses = Business::where('owner_user_id', $user->id)
                                ->with('owner')
                                ->latest()
                                ->paginate(10);
        } else {
            $businesses = collect();
        }

        return view('businesses.index', compact('businesses'));
    }

    public function create()
    {
        $this->authorize('create', Business::class);

        $users = [];
        if (auth()->user()->role === 'admin') {
            $users = User::where('role', 'business')->pluck('name', 'id');
        }

        return view('businesses.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'owner_user_id' => 'required|exists:users,id',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('business-logos', 'public');
            $data['logo'] = $path;
        }

        $business = Business::create($data);

        return redirect()->route('businesses.index')
            ->with('success', 'Negocio creado exitosamente.');
    }

    public function show(Business $business)
    {
        $campaigns = $business->campaigns()
            ->where('status', 'active')
            ->where('starts_at', '<=', now())
            ->where(function($query) {
                $query->where('ends_at', '>=', now())
                      ->orWhereNull('ends_at');
            })
            ->latest()
            ->get();

        $business->load('affiliates');

        $reviewsEnabled = Schema::hasTable('business_reviews');
        $reviews = collect();
        $reviewCount = 0;
        $averageRating = 0;
        $userReview = null;

        if ($reviewsEnabled) {
            $business->load('reviews.user');
            $reviews = $business->reviews->sortByDesc('created_at')->values();
            $reviewCount = $reviews->count();
            $averageRating = $reviewCount > 0 ? round((float) $reviews->avg('rating'), 1) : 0;
            $userReview = $reviews->firstWhere('user_id', auth()->id());
        }

        $canLeaveReview = Movement::query()
            ->whereHas('affiliate', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->whereHas('purchase', function ($query) use ($business) {
                $query->where('business_id', $business->id);
            })
            ->exists() && $reviewsEnabled;

        return view('businesses.show', [
            'business' => $business,
            'campaigns' => $campaigns,
            'reviews' => $reviews,
            'reviewCount' => $reviewCount,
            'averageRating' => $averageRating,
            'userReview' => $userReview,
            'canLeaveReview' => $canLeaveReview,
            'reviewsEnabled' => $reviewsEnabled,
        ]);
    }

    public function storeReview(Request $request, Business $business)
    {
        if (! Schema::hasTable('business_reviews')) {
            return redirect()
                ->route('businesses.show', $business)
                ->with('error', 'La funcionalidad de reseñas aún no está disponible. Ejecuta la migración pendiente.');
        }

        $canLeaveReview = Movement::query()
            ->whereHas('affiliate', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->whereHas('purchase', function ($query) use ($business) {
                $query->where('business_id', $business->id);
            })
            ->exists();

        abort_unless($canLeaveReview, 403, 'No puedes dejar una reseña para este negocio todavía.');

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        BusinessReview::updateOrCreate(
            [
                'business_id' => $business->id,
                'user_id' => $request->user()->id,
            ],
            $validated
        );

        return redirect()
            ->route('businesses.show', $business)
            ->with('success', 'Tu reseña fue guardada correctamente.');
    }

    public function edit(Business $business)
    {
        $this->authorize('update', $business);

        $users = [];
        if (auth()->user()->role === 'admin') {
            $users = User::where('role', 'business')->pluck('name', 'id');
        }

        return view('businesses.edit', compact('business', 'users'));
    }

    public function update(Request $request, Business $business)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'owner_user_id' => 'required|exists:users,id',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($business->logo) {
                Storage::disk('public')->delete($business->logo);
            }
            $path = $request->file('logo')->store('business-logos', 'public');
            $data['logo'] = $path;
        }

        $business->update($data);

        return redirect()->route('businesses.show', $business)
            ->with('success', 'Negocio actualizado exitosamente.');
    }

    public function destroy(Business $business)
    {
        // Delete logo if exists
        if ($business->logo) {
            Storage::disk('public')->delete($business->logo);
        }

        $business->delete();

        return redirect()->route('businesses.index')
            ->with('success', 'Negocio eliminado exitosamente.');
    }
}
