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
        $businesses = Business::with('owner')->paginate(10);
        return view('businesses.index', compact('businesses'));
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
        return view('businesses.show', [
            'business' => $business,
        ]);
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
