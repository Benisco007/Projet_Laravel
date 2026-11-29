<?php

namespace App\Http\Controllers;

use App\Models\Binome;
use App\Models\Memoire;
use App\Models\User;
use App\Services\PlagiatService;
use Illuminate\Http\Request;

class MemoireController extends Controller
{
    // Dashboard étudiant
    public function index()
    {
        // Récupérer les mémoires liés à l'étudiant (solo ou binôme via pivot)
        $memoires = auth()->user()->memoiresBinome()
            ->with(['etudiants', 'filiere'])
            ->latest()
            ->get();

        // Rétrocompatibilité si un mémoire n'a pas encore de ligne pivot
        if ($memoires->isEmpty()) {
            $memoiresDirects = auth()->user()->memoires()->with('filiere')->latest()->get();
            if ($memoiresDirects->isNotEmpty()) {
                foreach ($memoiresDirects as $m) {
                    if (!$m->etudiants()->where('users.id', auth()->id())->exists()) {
                        $m->etudiants()->attach(auth()->id(), ['est_soumetteur' => true]);
                    }
                }
                $memoires = auth()->user()->memoiresBinome()->with(['etudiants', 'filiere'])->latest()->get();
            }
        }

        return view('etudiant.dashboard', compact('memoires'));
    }

    // Formulaire de dépôt
    public function create()
    {
        $this->authorize('create', Memoire::class);

        // Blocage si mémoire déjà validé (solo ou binôme)
        $dejaValide = auth()->user()->memoiresBinome()
                            ->where('statut', 'valide')
                            ->exists()
                   || auth()->user()->memoires()
                            ->where('statut', 'valide')
                            ->exists();

        if ($dejaValide) {
            return redirect()->route('etudiant.dashboard')
                             ->with('error', 'Vous avez déjà un mémoire validé. Nouveau dépôt impossible.');
        }

        $filiere    = auth()->user()->load('filiere')->filiere;
        $encadreurs = User::where('role', 'encadreur')->get();
        $partenaire = Binome::getPartenaire(auth()->id());

        return view('etudiant.deposer', compact('filiere', 'encadreurs', 'partenaire'));
    }

    // Enregistrement du dépôt
    public function store(Request $request)
    {
        $this->authorize('create', Memoire::class);

        // 1. Blocage sécurité : mémoire déjà validé
        $dejaValide = auth()->user()->memoiresBinome()
                            ->where('statut', 'valide')
                            ->exists()
                   || auth()->user()->memoires()
                            ->where('statut', 'valide')
                            ->exists();

        if ($dejaValide) {
            return redirect()->route('etudiant.dashboard')
                             ->with('error', 'Dépôt impossible : vous avez déjà un mémoire validé.');
        }

        // 2. RÈGLE MÉTIER ABSOLUE : Si l'étudiant est enregistré dans un binôme officiel, IL NE PEUT PAS DÉPOSER EN SOLO !
        $partenaireOfficiel = Binome::getPartenaire(auth()->id());
        if ($partenaireOfficiel && $request->type_soutenance === 'solo') {
            return back()->withErrors([
                'type_soutenance' => "Dépôt en solo strictement refusé : vous êtes officiellement enregistré en binôme avec {$partenaireOfficiel->name} ({$partenaireOfficiel->matricule}). Votre soutenance doit obligatoirement être effectuée en binôme."
            ])->withInput();
        }

        $rules = [
            'titre'            => 'required|string|max:255',
            'resume'           => 'required|string',
            'mots_cles'        => 'nullable|string|max:255',
            'annee_academique' => 'nullable|string|max:9',
            'encadreur_id'     => 'nullable|exists:users,id',
            'fichier_pdf'      => 'required|file|mimes:pdf|max:' . (config('memoire.max_pdf_size_mb', 20) * 1024),
            'type_soutenance'  => 'required|in:solo,binome',
        ];

        // Si binôme, valider le matricule partenaire
        if ($request->type_soutenance === 'binome') {
            $rules['matricule_binome'] = 'required|string|exists:users,matricule';
        }

        $validated = $request->validate($rules, [
            'matricule_binome.required' => 'Le matricule de votre binôme est obligatoire pour une soutenance en binôme.',
            'matricule_binome.exists'   => 'Le matricule saisi ne correspond à aucun étudiant enregistré.',
        ]);

        // 3. Vérifier que le binôme est bien enregistré par l'administrateur et dans la même filière
        $binomeUser = null;
        if ($request->type_soutenance === 'binome') {
            $binomeUser = User::where('matricule', $request->matricule_binome)->first();

            if (!$binomeUser || !Binome::sontBinomes(auth()->id(), $binomeUser->id)) {
                return back()->withErrors([
                    'matricule_binome' => 'Ce matricule n\'est pas enregistré comme votre binôme officiel auprès de l\'administration.'
                ])->withInput();
            }

            // Sécurité supplémentaire : même filière
            if ($binomeUser->filiere_id !== auth()->user()->filiere_id) {
                return back()->withErrors([
                    'matricule_binome' => 'Votre binôme doit obligatoirement être inscrit dans la même filière que vous.'
                ])->withInput();
            }
        }

        // 4. Upload PDF
        $path = $request->file('fichier_pdf')->store(
            config('memoire.storage_path', 'memoires'),
            config('memoire.storage_disk', 'public')
        );

        // 5. Année académique
        $annee = $validated['annee_academique'] ?? (date('Y') . '-' . (date('Y') + 1));

        // 6. Créer le mémoire
        $memoire = Memoire::create([
            'titre'            => $validated['titre'],
            'resume'           => $validated['resume'],
            'mots_cles'        => $validated['mots_cles'] ?? null,
            'annee_academique' => $annee,
            'encadreur_id'     => $validated['encadreur_id'] ?? null,
            'filiere_id'       => auth()->user()->filiere_id,
            'fichier_pdf'      => $path,
            'statut'           => 'soumis',
            'type_soutenance'  => $validated['type_soutenance'],
            'etudiant_id'      => auth()->id(),
        ]);

        // 7. Lier le soumetteur dans la table pivot
        $memoire->etudiants()->attach(auth()->id(), ['est_soumetteur' => true]);

        // 8. Lier le binôme dans la table pivot
        if ($binomeUser) {
            $memoire->etudiants()->attach($binomeUser->id, ['est_soumetteur' => false]);
        }

        // 9. Lancer l'analyse anti-plagiat automatique
        app(PlagiatService::class)->analyser($memoire);

        return redirect()->route('etudiant.dashboard')
                         ->with('success', 'Mémoire soumis avec succès.');
    }

    // Détail mémoire étudiant
    public function show(Memoire $memoire)
    {
        $this->authorize('view', $memoire);
        $memoire->load(['etudiant', 'etudiants.filiere', 'filiere']);
        return view('etudiant.show', compact('memoire'));
    }
}
