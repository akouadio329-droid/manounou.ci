<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Prestataire;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
    public function store(Request $request, Prestataire $prestataire): RedirectResponse
    {
        abort_unless(Auth::user()->estClient(), 403, 'Seules les familles peuvent noter un prestataire.');

        $dejaAcceptee = $prestataire->demandes()
            ->where('client_id', Auth::id())
            ->where('statut', 'ACCEPTEE')
            ->exists();

        abort_unless($dejaAcceptee, 403, 'Vous devez avoir eu une demande de contact acceptée avec ce prestataire pour pouvoir le noter.');

        $validated = $request->validate([
            'note' => ['required', 'integer', 'min:1', 'max:5'],
            'commentaire' => ['nullable', 'string', 'max:1000'],
        ]);

        Avis::updateOrCreate(
            [
                'client_id' => Auth::id(),
                'prestataire_id' => $prestataire->id,
            ],
            [
                'note' => $validated['note'],
                'commentaire' => $validated['commentaire'] ?? null,
            ]
        );

        return back()->with('status', 'Merci, votre avis a été enregistré.');
    }
}
