<?php

namespace App\Http\Controllers;

use App\Models\Prestataire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrestataireController extends Controller
{
    public function index(Request $request)
    {
        $query = Prestataire::query()
            ->withAvg('avis', 'note')
            ->withCount('avis')
            ->where('disponible', true);

        if ($request->filled('ville')) {

            $query->where('ville', $request->ville);
        }

        if ($request->filled('type_service')) {

            $query->where('type_service', $request->type_service);
        }

        if ($request->filled('tarif_periode')) {

            $query->where('tarif_periode', $request->tarif_periode);
        }

        if ($request->filled('tarif_max')) {

            $query->where('tarif_montant', '<=', $request->tarif_max);
        }

        $prestataires = $query
            ->orderBy('nom')
            ->paginate(9)
            ->withQueryString();

        $villes = Prestataire::query()
            ->select('ville')
            ->distinct()
            ->orderBy('ville')
            ->pluck('ville');

        return view('prestataires.index', compact('prestataires', 'villes'));
    }

    public function show(Prestataire $prestataire)
    {
        $prestataire->loadAvg('avis', 'note')->loadCount('avis');

        $demandeExistante = null;
        $avisExistant = null;
        $peutNoter = false;

        if (Auth::check() && Auth::user()->estClient()) {
            $demandeExistante = $prestataire->demandes()
                ->where('client_id', Auth::id())
                ->latest()
                ->first();

            $avisExistant = $prestataire->avis()
                ->where('client_id', Auth::id())
                ->first();

            $peutNoter = $demandeExistante && $demandeExistante->statut === 'ACCEPTEE';
        }

        $avisListe = $prestataire->avis()->with('client')->latest()->get();

        return view('prestataires.show', compact(
            'prestataire',
            'demandeExistante',
            'avisExistant',
            'peutNoter',
            'avisListe',
        ));
    }
}
