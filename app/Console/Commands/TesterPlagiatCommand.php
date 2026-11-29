<?php

namespace App\Console\Commands;

use App\Models\Memoire;
use App\Services\PlagiatService;
use App\Support\SimilariteTexte;
use Illuminate\Console\Command;

class TesterPlagiatCommand extends Command
{
    protected $signature = 'plagiat:tester 
                            {id1? : ID du premier mémoire ou mémoire à analyser} 
                            {id2? : ID du second mémoire pour comparaison directe}
                            {--liste : Affiche la liste des mémoires et leurs scores}
                            {--tout : Ré-analyse tous les mémoires existants}';

    protected $description = 'Teste et vérifie l\'algorithme de détection de plagiat';

    public function handle(PlagiatService $plagiatService): int
    {
        if ($this->option('liste')) {
            return $this->listerMemoires();
        }

        if ($this->option('tout')) {
            return $this->reanalyserTout($plagiatService);
        }

        $id1 = $this->argument('id1');
        $id2 = $this->argument('id2');

        // Cas 1 : Aucun argument => Auto-test de l'algorithme avec des scénarios types
        if ($id1 === null) {
            return $this->lancerAutoTest();
        }

        // Cas 2 : Deux IDs => Comparaison directe entre deux mémoires
        if ($id2 !== null) {
            return $this->comparerDeuxMemoires((int) $id1, (int) $id2, $plagiatService);
        }

        // Cas 3 : Un seul ID => Analyse complète du mémoire par rapport à la base
        return $this->analyserMemoire((int) $id1, $plagiatService);
    }

    private function listerMemoires(): int
    {
        $memoires = Memoire::all(['id', 'titre', 'statut', 'score_similarite', 'memoire_similaire_id', 'fichier_pdf']);

        if ($memoires->isEmpty()) {
            $this->warn("Aucun mémoire enregistré dans la base de données.");
            return Command::SUCCESS;
        }

        $table = [];
        foreach ($memoires as $m) {
            $table[] = [
                'ID' => $m->id,
                'Titre' => mb_strimwidth($m->titre, 0, 40, '...'),
                'Statut' => $m->statut,
                'Score' => ($m->score_similarite !== null) ? $m->score_similarite . ' %' : 'Non analysé',
                'Similaire à' => $m->memoire_similaire_id ? '#' . $m->memoire_similaire_id : '-',
                'Fichier' => $m->fichier_pdf ? basename($m->fichier_pdf) : 'Aucun',
            ];
        }

        $this->table(['ID', 'Titre', 'Statut', 'Score', 'Similaire à', 'Fichier'], $table);
        return Command::SUCCESS;
    }

    private function reanalyserTout(PlagiatService $service): int
    {
        $memoires = Memoire::all();
        $this->info("Ré-analyse de " . $memoires->count() . " mémoires...");

        foreach ($memoires as $m) {
            $score = $service->analyser($m);
            $m->refresh();
            $this->line("Mémoire #{$m->id} : score = {$m->score_similarite}% (similaire à #" . ($m->memoire_similaire_id ?? '-') . ")");
        }

        $this->info("Tous les mémoires ont été ré-analysés avec succès.");
        return Command::SUCCESS;
    }

    private function lancerAutoTest(): int
    {
        $this->info("=== Auto-test de l'Algorithme Anti-Plagiat ENEAM ===");
        $this->newLine();

        $scenarios = [
            [
                'nom' => '1. Textes 100% identiques (Copier-coller pur)',
                'texteA' => "L'impact de la digitalisation bancaire sur l'inclusion financière au Bénin présente des opportunités majeures pour le développement économique des zones rurales.",
                'texteB' => "L'impact de la digitalisation bancaire sur l'inclusion financière au Bénin présente des opportunités majeures pour le développement économique des zones rurales.",
                'attendu' => '≥ 95%',
            ],
            [
                'nom' => '2. Paraphrase / reformulation partielle',
                'texteA' => "L'impact de la transformation digitale des banques sur l'inclusion financière au Bénin offre des perspectives considérables pour le tissu économique des communes rurales.",
                'texteB' => "L'impact de la digitalisation bancaire sur l'inclusion financière au Bénin présente des opportunités majeures pour le développement économique des zones rurales.",
                'attendu' => '40% - 85%',
            ],
            [
                'nom' => '3. Textes totalement différents (Sujets distincts)',
                'texteA' => "Étude comparative des systèmes d'imposition douanière au port autonome de Cotonou entre 2018 et 2023.",
                'texteB' => "Analyse de la micro-finance et impact sur l'autonomisation des femmes agricultrices dans le département de l'Alibori.",
                'attendu' => '< 15%',
            ],
        ];

        foreach ($scenarios as $s) {
            $score = SimilariteTexte::cosinus($s['texteA'], $s['texteB']);
            $pct = round($score * 100, 1);

            $this->line("<comment>{$s['nom']}</comment>");
            $this->line("  Attendu : {$s['attendu']} | Obtenu : <bold>{$pct}%</bold>");

            if ($pct >= 80) {
                $this->error("  -> ALERTE PLAGIAT CRITIQUE (Rejet automatique)");
            } elseif ($pct >= 40) {
                $this->warn("  -> SIMILARITÉ SUSPECTE (Examen validateur requis)");
            } else {
                $this->info("  -> CONFORME (Aucun plagiat détecté)");
            }
            $this->newLine();
        }

        $this->info("Conseil : Pour tester sur vos vrais fichiers PDF, exécutez :");
        $this->line("  <info>php artisan plagiat:tester <id_memoire></info>");
        $this->line("  <info>php artisan plagiat:tester <id_memoire_1> <id_memoire_2></info>");

        return Command::SUCCESS;
    }

    private function analyserMemoire(int $id, PlagiatService $service): int
    {
        $memoire = Memoire::find($id);
        if (!$memoire) {
            $this->error("Mémoire #{$id} introuvable.");
            return Command::FAILURE;
        }

        $this->info("Analyse du mémoire #{$memoire->id} : « {$memoire->titre} »");
        $this->line("Statut actuel : {$memoire->statut}");
        $this->line("Fichier PDF   : {$memoire->fichier_pdf}");

        $score = $service->analyser($memoire);
        $memoire->refresh();

        $this->newLine();
        $this->line("Longueur du texte extrait : " . mb_strlen((string) $memoire->texte_extrait) . " caractères");
        $this->info("Score final de similarité : " . $memoire->score_similarite . " %");

        if ($memoire->memoire_similaire_id) {
            $source = Memoire::find($memoire->memoire_similaire_id);
            $this->warn("Mémoire le plus proche : #{$source?->id} « {$source?->titre} »");
        } else {
            $this->line("Aucun mémoire similaire détecté dans la base.");
        }

        if ($memoire->score_similarite >= 80) {
            $this->error("Décision : REJET AUTOMATIQUE POUR PLAGIAT (> 80%)");
        } else {
            $this->info("Décision : Conforme pour évaluation.");
        }

        return Command::SUCCESS;
    }

    private function comparerDeuxMemoires(int $id1, int $id2, PlagiatService $service): int
    {
        $m1 = Memoire::find($id1);
        $m2 = Memoire::find($id2);

        if (!$m1 || !$m2) {
            $this->error("L'un des mémoires est introuvable (#{$id1} ou #{$id2}).");
            return Command::FAILURE;
        }

        $this->info("Comparaison directe entre :");
        $this->line("  [A] #{$m1->id} « {$m1->titre} »");
        $this->line("  [B] #{$m2->id} « {$m2->titre} »");

        // Assurer l'extraction
        $t1 = $m1->texte_extrait ?: $service->extraireTexte($m1);
        $t2 = $m2->texte_extrait ?: $service->extraireTexte($m2);

        if (!$t1 || !$t2) {
            $this->error("Impossible d'extraire le texte de l'un des fichiers PDF.");
            return Command::FAILURE;
        }

        $score = SimilariteTexte::cosinus($t1, $t2);
        $pct   = round($score * 100, 2);

        $this->newLine();
        $this->line("Taille texte A : " . mb_strlen($t1) . " car.");
        $this->line("Taille texte B : " . mb_strlen($t2) . " car.");
        $this->info("Score de similarité composite : {$pct} %");

        if ($pct >= 80) {
            $this->error("Résultat : Plagiat avéré (≥ 80%).");
        } elseif ($pct >= 40) {
            $this->warn("Résultat : Forte similarité thématique (40% - 80%).");
        } else {
            $this->info("Résultat : Documents distincts (< 40%).");
        }

        return Command::SUCCESS;
    }
}
