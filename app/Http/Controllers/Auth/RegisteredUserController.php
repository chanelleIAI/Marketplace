<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
	    'phone'    => ['required', 'string', 'max:20'],
            'avatar'   => ['required', 'image', 'max:2048'], // image obligatoire, max 2MB
        ]);
		//sauvegarde de l'avatar

		$avatarPath = $request->file('avatar')->store('avatars', 'public');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
	    'phone' =>$request->phone,
	    'avatar' =>$avatarPath,
	    'is_active' =>true,
        ]);

	// 4. Attacher automatiquement le rôle "buyer"
        $roleBuyer = Role::where('name', 'buyer')->first();
        $user->roles()->attach($roleBuyer->id);

	//declencher l'evenement d'inscription et envoyer un mail de verification
        event(new Registered($user));

	//connecter l'utilisateur automatiquement
        Auth::login($user);

	//le rediriger vers son dashboard
        return redirect(RouteServiceProvider::HOME);
    }
}
