<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Affiche le choix du type de compte à créer :
     * nounou/servante à la recherche d'un emploi, ou famille
     * à la recherche d'une aide à domicile.
     */
    public function create(): View
    {
        if (Auth::check()) {
            return view('auth.already-connected');
        }

        return view('auth.register');
    }
}
