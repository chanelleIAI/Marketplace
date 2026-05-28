<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    // Liste tous les utilisateurs
    public function index()
    {
        $utilisateurs = User::with('roles')
            ->latest()
            ->paginate(20);

        return view('admin.users.index', compact('utilisateurs'));
    }

    // Bloque ou débloque un compte
    public function toggleActive(User $user)
    {
        // Empêche de bloquer l'admin lui-même
        if ($user->isAdmin()) {
            return back()->with('error', 'Impossible de bloquer un administrateur.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $message = $user->is_active ? 'Compte activé.' : 'Compte suspendu.';

        return back()->with('success', $message);
    }
}
