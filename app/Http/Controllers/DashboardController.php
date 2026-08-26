<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->estPrestataire()) {

            $user->prestataire?->loadAvg('avis', 'note')->loadCount('avis');

            $demandes = $user->prestataire
                ? $user->prestataire->demandes()->with('client')->latest()->get()
                : collect();

            return view('dashboard', [
                'prestataire' => $user->prestataire,
                'demandes' => $demandes,
            ]);
        }

        $demandesEnvoyees = $user->demandesEnvoyees()->with('prestataire')->latest()->get();

        return view('dashboard', [
            'demandesEnvoyees' => $demandesEnvoyees,
        ]);
    }
}
