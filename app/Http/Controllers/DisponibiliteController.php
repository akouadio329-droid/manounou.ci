<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DisponibiliteController extends Controller
{
    public function update(): RedirectResponse
    {
        $user = Auth::user();

        abort_unless($user->estPrestataire() && $user->prestataire, 403);

        $prestataire = $user->prestataire;
        $prestataire->update(['disponible' => ! $prestataire->disponible]);

        return back()->with('status', $prestataire->disponible
            ? 'Votre profil est de nouveau visible par les familles.'
            : 'Votre profil est masqué. Vous pouvez le réactiver à tout moment.');
    }
}
