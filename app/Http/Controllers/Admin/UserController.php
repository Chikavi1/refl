<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
        // $this->middleware('can:admin');
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $users = User::with('affiliate')->latest()->paginate(10);
        } else {
            // For business users, get users who are their affiliates
            $business = $user->ownedBusinesses()->first();

            if ($business) {
                $users = User::with('affiliate')
                    ->whereHas('affiliate', function($query) use ($business) {
                        $query->where('business_id', $business->id);
                    })
                    ->latest()
                    ->paginate(10);
            } else {
                // If no business is found, create an empty paginator
                $users = User::where('id', 0)->paginate(10);
            }
        }

        return view('users.index', compact('users'));
    }

    public function show(User $user)
    {
        // Eager load the affiliate relationship with its movements
        $user->load(['affiliate' => function($query) {
            $query->with(['movements' => function($q) {
                $q->orderBy('created_at', 'desc');
            }]);
        }]);

        // Debug output - remove this after testing
        \Log::info('User data:', [
            'user' => $user->toArray(),
            'affiliate' => $user->affiliate ? $user->affiliate->toArray() : null,
            'movements' => $user->affiliate ? $user->affiliate->movements->toArray() : []
        ]);

        return view('users.show', compact('user'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'in:admin,user,business'],
        ]);

        // Hash the password
        $data['password'] = bcrypt($data['password']);

        User::create($data);

        return redirect()->route('users.index')
            ->with('success', 'Usuario creado exitosamente');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', 'string', 'in:admin,user,business'],
        ]);

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'Usuario actualizado exitosamente');
    }

    public function destroy(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'No puedes eliminar tu propio usuario');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Usuario eliminado exitosamente');
    }
}
