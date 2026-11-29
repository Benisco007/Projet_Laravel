<?php

namespace App\Models;

use App\Models\Binome;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Memoire extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'resume',
        'mots_cles',
        'annee_academique',
        'fichier_pdf',
        'statut',
        'motif_rejet',
        'telechargement_autorise',
        'embargo_date',
        'etudiant_id',
        'encadreur_id',
        'filiere_id',
        'type_soutenance',
        'texte_extrait',
        'score_similarite',
        'memoire_similaire_id',
    ];

    protected $casts = [
        'telechargement_autorise' => 'boolean',
        'embargo_date' => 'date',
        'score_similarite' => 'decimal:2',
    ];

    public function scopeValides(Builder $query): Builder
    {
        return $query->where('statut', 'valide');
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function encadreur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'encadreur_id');
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function validations(): HasMany
    {
        return $this->hasMany(Validation::class);
    }

    public function favoris(): HasMany
    {
        return $this->hasMany(Favori::class);
    }

    public function historiqueLectures(): HasMany
    {
        return $this->hasMany(HistoriqueLecture::class);
    }

    public function memoireSimilaire(): BelongsTo
    {
        return $this->belongsTo(Memoire::class, 'memoire_similaire_id');
    }

    public function etudiants()
    {
        return $this->belongsToMany(User::class, 'memoire_etudiant')
                    ->withPivot('est_soumetteur')
                    ->withTimestamps();
    }

    /**
     * Récupère tous les étudiants associés à ce mémoire (1 si solo, 2 si binôme).
     */
    public function getAuteurs(): \Illuminate\Support\Collection
    {
        // 1. Si la relation etudiants est chargée et contient des résultats
        if ($this->relationLoaded('etudiants') && $this->etudiants->isNotEmpty()) {
            return $this->etudiants;
        }

        // 2. Sinon, interroger la table pivot memoire_etudiant
        $etudiants = $this->etudiants()->with('filiere')->get();
        if ($etudiants->isNotEmpty()) {
            return $etudiants;
        }

        // 3. Repli sur le créateur principal (etudiant_id)
        $auteurs = collect();
        if ($this->etudiant) {
            $auteurs->push($this->etudiant);
        }

        // 4. Si c'est un binôme mais qu'un seul étudiant est présent, chercher le partenaire officiel
        if ($this->type_soutenance === 'binome' && $this->etudiant_id) {
            $partenaire = Binome::getPartenaire($this->etudiant_id);
            if ($partenaire && ! $auteurs->contains('id', $partenaire->id)) {
                $auteurs->push($partenaire);
            }
        }

        return $auteurs;
    }

    /**
     * Indique si ce mémoire est un travail en binôme.
     */
    public function getEstBinomeAttribute(): bool
    {
        return $this->type_soutenance === 'binome' || $this->getAuteurs()->count() > 1;
    }

    /**
     * Retourne les noms de tous les auteurs formatés (ex: "Nom 1 & Nom 2").
     */
    public function getNomsAuteursAttribute(): string
    {
        $auteurs = $this->getAuteurs();
        if ($auteurs->isEmpty()) {
            return $this->etudiant?->name ?? '—';
        }

        return $auteurs->pluck('name')->join(' & ');
    }

    public function estVisible(): bool
    {
        return $this->statut === 'valide'
            && ($this->embargo_date === null || $this->embargo_date->isPast());
    }
}
