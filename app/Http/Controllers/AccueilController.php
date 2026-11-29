<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\User;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index(Request $request)
    {
        $query = Memoire::with(['filiere', 'etudiant', 'etudiants'])
                        ->where('statut', 'valide');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('titre', 'like', '%' . $request->search . '%')
                  ->orWhere('mots_cles', 'like', '%' . $request->search . '%')
                  ->orWhere('resume', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filiere) {
            $query->where('filiere_id', $request->filiere);
        }

        if ($request->annee) {
            $query->where('annee_academique', $request->annee);
        }

        $memoires  = $query->latest()->paginate(9)->withQueryString();
        $filieres  = Filiere::withCount(['memoires' => fn ($q) => $q->where('statut', 'valide')])->orderBy('nom')->get();
        $annees    = Memoire::where('statut', 'valide')
                            ->whereNotNull('annee_academique')
                            ->distinct()
                            ->orderByDesc('annee_academique')
                            ->pluck('annee_academique');

        $stats = [
            'total_valides'    => Memoire::where('statut', 'valide')->count(),
            'total_filieres'   => Filiere::count(),
            'total_etudiants'  => User::where('role', 'etudiant')->count(),
            'total_soumis'     => Memoire::count(),
        ];

        return view('accueil', compact('memoires', 'filieres', 'annees', 'stats'));
    }

    public function catalogue(Request $request)
    {
        $query = Memoire::with(['filiere', 'etudiant', 'etudiants'])
                        ->where('statut', 'valide');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('titre', 'like', '%' . $request->search . '%')
                  ->orWhere('mots_cles', 'like', '%' . $request->search . '%')
                  ->orWhere('resume', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filiere) {
            $query->where('filiere_id', $request->filiere);
        }
        if ($request->annee) {
            $query->where('annee_academique', $request->annee);
        }

        $memoires = $query->latest()->paginate(12)->withQueryString();
        $filieres = Filiere::orderBy('nom')->get();
        $annees   = Memoire::where('statut', 'valide')
                           ->whereNotNull('annee_academique')
                           ->distinct()
                           ->orderByDesc('annee_academique')
                           ->pluck('annee_academique');

        return view('catalogue', compact('memoires', 'filieres', 'annees'));
    }
}
