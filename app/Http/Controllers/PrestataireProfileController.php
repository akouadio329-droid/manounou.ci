<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PrestataireProfileController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        abort_unless($user->estPrestataire() && $user->prestataire, 403);

        $prestataire = $user->prestataire;

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenoms' => ['required', 'string', 'max:255'],
            'telephone' => ['required', 'string', 'max:30'],
            'type_service' => ['required', 'in:NOUNOU,SERVANTE'],
            'ville' => ['required', 'string', 'in:'.implode(',', config('ivoire.villes'))],
            'quartier' => ['nullable', 'string', 'max:255'],
            'experience_annees' => ['required', 'integer', 'min:0', 'max:60'],
            'tarif_periode' => ['required', 'in:JOURNALIER,MENSUEL'],
            'tarif_montant' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],

            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'cv.mimes' => 'Le CV doit être un fichier PDF, DOC ou DOCX.',
            'cv.max' => 'Le CV ne doit pas dépasser 5 Mo.',

            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'La photo doit être au format JPG ou PNG.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ]);

        if ($request->hasFile('cv')) {
            if ($prestataire->cv_path) {
                Storage::disk('public')->delete($prestataire->cv_path);
            }

            $validated['cv_path'] = $request->file('cv')->store('cvs', 'public');
        }

        if ($request->hasFile('photo')) {
            if ($prestataire->photo_path) {
                Storage::disk('public')->delete($prestataire->photo_path);
            }

            $validated['photo_path'] = $request->file('photo')->store('photos', 'public');
        }

        unset($validated['cv'], $validated['photo']);

        $prestataire->update($validated);

        $user->update([
            'name' => $validated['prenoms'].' '.$validated['nom'],
            'telephone' => $validated['telephone'],
            'ville' => $validated['ville'],
        ]);

        return back()->with('status', 'Votre profil a été mis à jour.');
    }
}
