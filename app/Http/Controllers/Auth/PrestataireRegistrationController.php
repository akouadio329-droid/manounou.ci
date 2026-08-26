<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Prestataire;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PrestataireRegistrationController extends Controller
{
    /**
     * Formulaire d'inscription pour une nounou/servante à la
     * recherche d'un emploi.
     */
    public function create(): View
    {
        if (Auth::check()) {
            return view('auth.already-connected');
        }

        return view('auth.register-prestataire');
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('register.prestataire');
        }

        $validated = $request->validate([

            'nom' => ['required', 'string', 'max:255'],
            'prenoms' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],

            'telephone' => ['required', 'string', 'max:30'],
            'type_service' => ['required', 'in:NOUNOU,SERVANTE'],
            'ville' => ['required', 'string', 'in:'.implode(',', config('ivoire.villes'))],
            'quartier' => ['nullable', 'string', 'max:255'],
            'experience_annees' => ['required', 'integer', 'min:0', 'max:60'],
            'tarif_periode' => ['required', 'in:JOURNALIER,MENSUEL'],
            'tarif_montant' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],

            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],

        ], [

            'cv.required' => 'Veuillez joindre votre CV.',
            'cv.mimes' => 'Le CV doit être un fichier PDF, DOC ou DOCX.',
            'cv.max' => 'Le CV ne doit pas dépasser 5 Mo.',

            'photo.required' => 'Veuillez ajouter une photo de profil.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'La photo doit être au format JPG ou PNG.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ]);

        $cvPath = $request->file('cv')->store('cvs', 'public');
        $photoPath = $request->file('photo')->store('photos', 'public');

        $user = User::create([
            'name' => $validated['prenoms'].' '.$validated['nom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'PRESTATAIRE',
            'telephone' => $validated['telephone'],
            'ville' => $validated['ville'],
        ]);

        Prestataire::create([
            'user_id' => $user->id,
            'nom' => $validated['nom'],
            'prenoms' => $validated['prenoms'],
            'telephone' => $validated['telephone'],
            'type_service' => $validated['type_service'],
            'ville' => $validated['ville'],
            'quartier' => $validated['quartier'] ?? null,
            'experience_annees' => $validated['experience_annees'],
            'tarif_montant' => $validated['tarif_montant'],
            'tarif_periode' => $validated['tarif_periode'],
            'description' => $validated['description'] ?? null,
            'cv_path' => $cvPath,
            'photo_path' => $photoPath,
            'disponible' => true,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
