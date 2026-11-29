<?php

namespace App\Http\Controllers;

use App\Models\Binome;
use App\Models\User;
use Illuminate\Http\Request;

class AdminBinomeController extends Controller
{
    public function index()
    {
        $binomes = Binome::with(['etudiant1.filiere', 'etudiant2.filiere'])
                         ->orderByDesc('annee_academique')
                         ->paginate(20);
        return view('admin.binomes.index', compact('binomes'));
    }

    public function create()
    {
        $etudiants = User::where('role', 'etudiant')
                         ->with('filiere')
                         ->orderBy('name')
                         ->get();

        return view('admin.binomes.create', compact('etudiants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'etudiant1_id'     => 'required|exists:users,id',
            'etudiant2_id'     => 'required|exists:users,id|different:etudiant1_id',
            'annee_academique' => 'required|string|max:9',
        ], [
            'etudiant2_id.different' => 'Les deux étudiants du binôme doivent être différents.',
        ]);

        $etudiant1 = User::with('filiere')->findOrFail($request->etudiant1_id);
        $etudiant2 = User::with('filiere')->findOrFail($request->etudiant2_id);

        // RÈGLE MÉTIER ABSOLUE : Les deux étudiants doivent appartenir à la MÊME filière
        if (!$etudiant1->filiere_id || !$etudiant2->filiere_id || $etudiant1->filiere_id !== $etudiant2->filiere_id) {
            $filiere1 = $etudiant1->filiere?->nom ?? 'Non définie';
            $filiere2 = $etudiant2->filiere?->nom ?? 'Non définie';

            return back()->withErrors([
                'etudiant2_id' => "Association impossible : les deux étudiants doivent appartenir à la même filière. ({$etudiant1->name} est en {$filiere1}, tandis que {$etudiant2->name} est en {$filiere2})."
            ])->withInput();
        }

        // Vérifie qu'ils ne sont pas déjà associés en binôme
        if (Binome::sontBinomes($request->etudiant1_id, $request->etudiant2_id)) {
            return back()->withErrors([
                'etudiant2_id' => 'Ce binôme est déjà enregistré dans le système.'
            ])->withInput();
        }

        Binome::create($request->only('etudiant1_id', 'etudiant2_id', 'annee_academique'));

        return redirect()->route('admin.binomes.index')
                         ->with('success', "Binôme enregistré avec succès pour la filière {$etudiant1->filiere->nom}.");
    }

    public function destroy(Binome $binome)
    {
        $binome->delete();
        return back()->with('success', 'Binôme dissous avec succès.');
    }
}
