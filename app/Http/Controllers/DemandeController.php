<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Prestataire;
use App\Notifications\DemandeStatutMisAJourNotification;
use App\Notifications\NouvelleDemandeNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemandeController extends Controller
{
    public function store(Request $request, Prestataire $prestataire): RedirectResponse
    {
        abort_unless(Auth::user()->estClient(), 403, "Seules les familles peuvent envoyer une demande de contact.");

        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $dejaEnAttente = Demande::query()
            ->where('client_id', Auth::id())
            ->where('prestataire_id', $prestataire->id)
            ->where('statut', 'EN_ATTENTE')
            ->exists();

        if ($dejaEnAttente) {
            return back()->with('error', 'Vous avez déjà une demande en attente auprès de cette personne.');
        }

        $demande = Demande::create([
            'client_id' => Auth::id(),
            'prestataire_id' => $prestataire->id,
            'message' => $validated['message'] ?? null,
            'statut' => 'EN_ATTENTE',
        ]);

        $prestataire->user->notify(new NouvelleDemandeNotification($demande));

        return back()->with('status', 'Votre demande a été envoyée. La personne va être notifiée.');
    }

    public function update(Request $request, Demande $demande): RedirectResponse
    {
        abort_unless(
            Auth::user()->estPrestataire() && $demande->prestataire->user_id === Auth::id(),
            403,
            "Vous n'êtes pas autorisé à répondre à cette demande."
        );

        $validated = $request->validate([
            'statut' => ['required', 'in:ACCEPTEE,REFUSEE'],
        ]);

        $demande->update(['statut' => $validated['statut']]);

        $demande->client->notify(new DemandeStatutMisAJourNotification($demande));

        return back()->with('status', $validated['statut'] === 'ACCEPTEE'
            ? 'Demande acceptée. La famille peut désormais voir vos coordonnées.'
            : 'Demande refusée.');
    }
}
