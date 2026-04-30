<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('team')->whereIn('role', ['employee', 'manager']);

        if ($request->filled('role') && in_array($request->role, ['employee', 'manager'])) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $teams = Team::all();

        return view('pages.admin.users.index', compact('users', 'teams'));
    }

    public function create(Request $request)
    {
        $teams       = Team::all();
        $defaultRole = in_array($request->role, ['employee', 'manager']) ? $request->role : 'employee';

        return view('pages.admin.users.create', compact('teams', 'defaultRole'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'unique:users,email'],
            'password'              => ['required', 'min:8', 'confirmed'],
            'role'                  => ['required', 'in:employee,manager'],
            'team_id'               => ['nullable', 'exists:teams,id'],
        ]);

        $validated['password']  = Hash::make($validated['password']);
        $validated['is_active'] = true;

        $user = User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', ucfirst($validated['role']) . ' "' . $user->name . '" créé avec succès.');
    }

    public function edit(User $user)
    {
        $teams = Team::all();
        return view('pages.admin.users.edit', compact('user', 'teams'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email,' . $user->id],
            'role'     => ['required', 'in:employee,manager'],
            'team_id'  => ['nullable', 'exists:teams,id'],
            'password' => ['nullable', 'min:8', 'confirmed'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activé' : 'suspendu';

        return back()->with('success', "Compte utilisateur {$status} avec succès.");
    }
}
