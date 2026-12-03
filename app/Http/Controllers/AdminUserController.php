<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    private const ROLES = ['admin', 'viewer'];

    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin' && auth()->user()->is_active, 403);
    }

    public function index()
    {
        $this->ensureAdmin();
        $users = User::query()->orderBy('name')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'string', 'min:10'],
            'role'       => ['required', Rule::in(self::ROLES)],
            'can_kyntus' => ['nullable', 'boolean'],
            'can_tesseo' => ['nullable', 'boolean'],
        ]);

        $isAdmin = $data['role'] === 'admin';

        User::create([
            'name'       => $data['name'],
            'email'      => strtolower($data['email']),
            'password'   => Hash::make($data['password']),
            'role'       => $data['role'],
            'is_active'  => true,
            'can_kyntus' => $isAdmin || $request->boolean('can_kyntus'),
            'can_tesseo' => $isAdmin || $request->boolean('can_tesseo'),
        ]);

        return back()->with('success', 'Compte créé avec succès.');
    }

    public function update(Request $request, User $user)
    {
        $this->ensureAdmin();

        // name / email sont facultatifs : le formulaire de la liste n'envoie que rôle + accès.
        $data = $request->validate([
            'name'       => ['sometimes', 'required', 'string', 'max:255'],
            'email'      => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'       => ['required', Rule::in(self::ROLES)],
            'can_kyntus' => ['nullable', 'boolean'],
            'can_tesseo' => ['nullable', 'boolean'],
        ]);

        // L'administrateur connecté ne peut pas se retirer lui-même ses droits.
        if ($user->id === auth()->id() && $data['role'] !== 'admin') {
            return back()->withErrors(['user' => 'Vous ne pouvez pas modifier votre propre rôle.']);
        }

        $isAdmin = $data['role'] === 'admin';

        $payload = [
            'role'       => $data['role'],
            'can_kyntus' => $isAdmin || $request->boolean('can_kyntus'),
            'can_tesseo' => $isAdmin || $request->boolean('can_tesseo'),
        ];
        if (isset($data['name']))  { $payload['name']  = $data['name']; }
        if (isset($data['email'])) { $payload['email'] = strtolower($data['email']); }

        $user->update($payload);

        return back()->with('success', 'Compte mis à jour.');
    }

    public function toggle(User $user)
    {
        $this->ensureAdmin();

        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Vous ne pouvez pas désactiver votre propre compte.']);
        }

        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'Statut du compte modifié.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'password' => ['required', 'string', 'min:10'],
        ]);

        $user->update(['password' => Hash::make($data['password'])]);
        return back()->with('success', 'Mot de passe réinitialisé.');
    }
}