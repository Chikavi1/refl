<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Business;
use Illuminate\Support\Str;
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
        ]);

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

        return view('businesses.show', [
            'business' => $business,
            'campaigns' => $campaigns
        ]);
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
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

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
