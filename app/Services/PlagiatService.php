<?php

namespace App\Services;

use App\Models\Memoire;
use App\Models\Validation;
use App\Notifications\StatutMemoireNotification;
use App\Support\SimilariteTexte;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Service d'analyse anti-plagiat.
 *
 * Algorithme :
 *   1. Extraction du texte brut depuis le PDF (via smalot/pdfparser).
 *   2. Comparaison avec les autres mémoires (validés, en vérification ou soumis).
 *      Si un mémoire de comparaison n'a pas encore de texte extrait, extraction automatique à la volée.
 *   3. Score = SimilariteTexte::cosinus(texteA, texteB) qui combine shingling trigrammes et cosinus TF.
 *   4. Enregistrement du score de similarité (%) et du mémoire similaire le plus proche.
 *   5. Rejet automatique si score ≥ SEUIL_REJET (80%).
 */
class PlagiatService
{
    /** Seuil (0 à 1) de rejet automatique (80%). */
    public const SEUIL_REJET = 0.80;

    /** Nombre maximal de caractères stockés en base pour le texte extrait. */
    private const LIMITE_CARACTERES = 500_000;

    /**
     * Analyse un mémoire par rapport aux autres mémoires de la base.
     *
     * @param Memoire $memoire
     * @return float Score entre 0.0 et 1.0
     */
    public function analyser(Memoire $memoire): float
    {
        // 1. Extraction du texte depuis le PDF
        $texte = $this->extraireTexte($memoire);

        $memoire->forceFill(['texte_extrait' => $texte !== '' ? $texte : null])->save();

        if ($texte === '') {
            Log::warning("PlagiatService: texte vide pour mémoire #{$memoire->id} — PDF scanné ou illisible.");
            return 0.0;
        }

        // 2. Comparaison avec tous les mémoires (validés, en vérification ou soumis)
        $meilleurScore    = 0.0;
        $memoireSimilaire = null;

        Memoire::query()
            ->select(['id', 'titre', 'texte_extrait', 'fichier_pdf', 'statut'])
            ->where('id', '!=', $memoire->id)
            ->whereIn('statut', ['valide', 'soumis', 'en_verification'])
            ->cursor()
            ->each(function (Memoire $autre) use ($texte, &$meilleurScore, &$memoireSimilaire) {
                $autreTexte = $autre->texte_extrait;

                // Extraction à la volée si le mémoire cible n'avait pas encore de texte extrait
                if (empty($autreTexte) && !empty($autre->fichier_pdf)) {
                    $autreTexte = $this->extraireTexte($autre);
                    if ($autreTexte !== '') {
                        $autre->forceFill(['texte_extrait' => $autreTexte])->save();
                    }
                }

                if (empty($autreTexte)) {
                    return;
                }

                $score = SimilariteTexte::cosinus($texte, $autreTexte);

                if ($score > $meilleurScore) {
                    $meilleurScore    = $score;
                    $memoireSimilaire = $autre;
                }
            });

        // 3. Enregistrement du meilleur score trouvé et de la référence
        $memoire->forceFill([
            'score_similarite'     => round($meilleurScore * 100, 2),
            'memoire_similaire_id' => $meilleurScore > 0.05 ? $memoireSimilaire?->id : null,
        ])->save();

        // 4. Rejet automatique si seuil critique atteint
        if ($meilleurScore >= self::SEUIL_REJET && $memoireSimilaire) {
            $this->rejeterPourPlagiat($memoire, $meilleurScore, $memoireSimilaire);
        }

        return $meilleurScore;
    }

    /**
     * Extrait le texte d'un PDF en utilisant smalot/pdfparser.
     */
    public function extraireTexte(Memoire $memoire): string
    {
        try {
            $disque = config('memoire.storage_disk', 'public');
            $chemin = Storage::disk($disque)->path($memoire->fichier_pdf);

            if (! file_exists($chemin)) {
                Log::error("PlagiatService: fichier PDF introuvable sur le disque → {$chemin}");
                return '';
            }

            $parserClass = 'Smalot\\PdfParser\\Parser';
            if (! class_exists($parserClass)) {
                Log::error('PlagiatService: classe Smalot\\PdfParser\\Parser introuvable.');
                return '';
            }

            /** @var \Smalot\PdfParser\Parser $parser */
            $parser = new $parserClass();
            $pdf    = $parser->parseFile($chemin);
            $texte  = $pdf->getText();

            // Normalisation des espaces multiples et retours à la ligne
            $texte = preg_replace('/\s+/u', ' ', $texte) ?? $texte;
            $texte = trim($texte);

            if ($texte === '') {
                Log::warning("PlagiatService: le PDF #{$memoire->id} ne contient aucun texte extractible.");
                return '';
            }

            return mb_substr($texte, 0, self::LIMITE_CARACTERES, 'UTF-8');

        } catch (Throwable $e) {
            Log::error("PlagiatService: erreur d'extraction PDF #{$memoire->id} → {$e->getMessage()}");
            return '';
        }
    }

    private function rejeterPourPlagiat(Memoire $memoire, float $score, Memoire $memoireSimilaire): void
    {
        $motif = sprintf(
            'Rejet automatique — Plagiat détecté : %.1f %% de similarité avec le mémoire « %s » (réf. #%d).',
            $score * 100,
            $memoireSimilaire->titre,
            $memoireSimilaire->id
        );

        $statutPrecedent = $memoire->statut;

        DB::transaction(function () use ($memoire, $statutPrecedent, $motif) {
            Validation::create([
                'memoire_id'       => $memoire->id,
                'validateur_id'    => null, // décision automatique du système
                'statut_precedent' => $statutPrecedent,
                'statut_nouveau'   => 'rejete',
                'motif_rejet'      => $motif,
            ]);

            $memoire->update([
                'statut'      => 'rejete',
                'motif_rejet' => $motif,
            ]);
        });

        try {
            $memoire->etudiant->notify(new StatutMemoireNotification($memoire->fresh()));
        } catch (Throwable $e) {
            Log::warning("PlagiatService: notification rejet échouée pour mémoire #{$memoire->id}");
        }
    }
}
