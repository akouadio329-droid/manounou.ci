<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ClientRegistrationController extends Controller
{
    /**
     * Formulaire d'inscription pour une famille/un particulier
     * à la recherche d'une nounou ou d'une aide à domicile.
     */
    public function create(): View
    {
        if (Auth::check()) {
            return view('auth.already-connected');
        }

        return view('auth.register-client');
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('register.client');
        }

        $validated = $request->validate([

            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'telephone' => ['required', 'string', 'max:30'],
            'ville' => ['required', 'string', 'in:'.implode(',', config('ivoire.villes'))],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'CLIENT',
            'telephone' => $validated['telephone'],
            'ville' => $validated['ville'],
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
