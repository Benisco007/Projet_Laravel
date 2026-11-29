<?php

namespace App\Support;

/**
 * Détection de similarité textuelle pour l'anti-plagiat académique.
 *
 * Stratégie combinée :
 *   1. Fingerprinting par shingling (n-grammes de mots) — détecte les passages copiés
 *      même après légère reformulation phrase par phrase.
 *   2. Similarité cosinus TF-IDF — mesure la proximité thématique globale
 *      (résistante aux changements de synonymes courants).
 *   3. Score final = MAX(shingling, cosinus) — le plus élevé des deux l'emporte,
 *      pour être sensible autant au copier-coller qu'au paraphrasage massif.
 */
class SimilariteTexte
{
    // -------------------------------------------------------------------------
    // Configuration
    // -------------------------------------------------------------------------

    /** Taille du shingle en nombre de mots (3 = trigrammes). */
    private const TAILLE_SHINGLE = 3;

    /** Nombre max de shingles comparés (performance). */
    private const MAX_SHINGLES = 50_000;

    /** Nombre max de mots du vocabulaire pour le cosinus (les plus fréquents). */
    private const MAX_VOCABULAIRE = 5_000;

    /** Liste exhaustive de mots vides français et anglais (stop-words). */
    private const MOTS_VIDES = [
        // Articles, déterminants
        'le','la','les','un','une','des','du','de','d',
        'ce','cet','cette','ces','mon','ma','mes','ton','ta','tes',
        'son','sa','ses','notre','nos','votre','vos','leur','leurs',
        // Prépositions
        'à','au','aux','par','pour','sur','sous','dans','entre','vers',
        'chez','avec','sans','contre','depuis','pendant','après','avant',
        'selon','durant','parmi','malgré',
        // Conjonctions
        'et','ou','ni','mais','donc','or','car','que','qui','quoi',
        'dont','où','si','comme','bien','même','puis','ensuite',
        // Verbes courants conjugués
        'est','sont','a','ont','été','avoir','être','fait','font',
        'peut','peuvent','doit','doivent','va','vont','fait','feront',
        'sera','seront','était','étaient','avait','avaient',
        // Pronoms
        'je','tu','il','elle','nous','vous','ils','elles','me','te',
        'se','lui','y','en','on','soi',
        // Adverbes courants
        'pas','plus','très','trop','peu','assez','aussi','ainsi',
        'tout','tous','toute','toutes','déjà','encore','jamais',
        'souvent','parfois','toujours','ici','là','alors',
        // Mots anglais courants (pour résumés en anglais)
        'the','a','an','in','on','at','to','of','and','or','but',
        'is','are','was','were','has','have','had','be','been',
        'this','that','these','those','with','for','from',
        'by','as','it','its','not','no','so','than','then',
        'when','where','how','what','which','who','will','would',
        'can','could','may','might','should','shall',
    ];

    // -------------------------------------------------------------------------
    // API publique
    // -------------------------------------------------------------------------

    /**
     * Score composite : 0 (aucune similarité) → 1 (textes identiques).
     *
     * @param string $texteA Texte du mémoire à analyser
     * @param string $texteB Texte d'un mémoire de référence
     */
    public static function cosinus(string $texteA, string $texteB): float
    {
        if ($texteA === '' || $texteB === '') {
            return 0.0;
        }

        $motA = self::tokeniser($texteA);
        $motB = self::tokeniser($texteB);

        if ($motA === [] || $motB === []) {
            return 0.0;
        }

        $scoreShingling = self::jaccardShingles($motA, $motB);
        $scoreCosinus   = self::cosinusTf($motA, $motB);

        // On prend le maximum : si l'un des deux révèle une similarité élevée, c'est suspect.
        return max($scoreShingling, $scoreCosinus);
    }

    /**
     * Retourne les fréquences des tokens (utilisé pour débogage ou stats).
     *
     * @return array<string, int>
     */
    public static function frequences(string $texte): array
    {
        $mots = self::tokeniser($texte);
        $freq = [];
        foreach ($mots as $mot) {
            $freq[$mot] = ($freq[$mot] ?? 0) + 1;
        }
        return $freq;
    }

    // -------------------------------------------------------------------------
    // Méthodes internes
    // -------------------------------------------------------------------------

    /**
     * Jaccard sur les shingles (n-grammes de mots).
     * Idéal pour détecter les passages copiés mot à mot.
     * J(A,B) = |A ∩ B| / |A ∪ B|
     */
    private static function jaccardShingles(array $motA, array $motB): float
    {
        $shinglesA = self::construireShingles($motA);
        $shinglesB = self::construireShingles($motB);

        if ($shinglesA === [] || $shinglesB === []) {
            return 0.0;
        }

        $intersection = count(array_intersect_key($shinglesA, $shinglesB));
        $union        = count($shinglesA) + count($shinglesB) - $intersection;

        return $union > 0 ? $intersection / $union : 0.0;
    }

    /**
     * Similarité cosinus sur les fréquences TF des mots.
     * Résistant aux reformulations phrase par phrase ; capte le plagiat thématique.
     */
    private static function cosinusTf(array $motA, array $motB): float
    {
        $freqA = self::compterFrequences($motA);
        $freqB = self::compterFrequences($motB);

        // Restreindre au vocabulaire partagé (et aux MAX_VOCABULAIRE mots les plus fréquents)
        $vocab = array_keys(array_intersect_key($freqA, $freqB));
        if ($vocab === []) {
            return 0.0;
        }

        // Limiter le vocabulaire aux mots les plus fréquents dans A pour la performance
        arsort($freqA);
        $topVocabA = array_slice(array_keys($freqA), 0, self::MAX_VOCABULAIRE, true);
        $vocab     = array_intersect($vocab, $topVocabA);

        $produit = 0.0;
        $sommeCarre_A = 0.0;
        $sommeCarre_B = 0.0;

        foreach ($vocab as $mot) {
            $a = $freqA[$mot] ?? 0;
            $b = $freqB[$mot] ?? 0;
            $produit      += $a * $b;
            $sommeCarre_A += $a * $a;
            $sommeCarre_B += $b * $b;
        }

        // Ajouter les mots non partagés pour les normes
        foreach ($freqA as $mot => $v) {
            if (!isset($freqB[$mot])) {
                $sommeCarre_A += $v * $v;
            }
        }
        foreach ($freqB as $mot => $v) {
            if (!isset($freqA[$mot])) {
                $sommeCarre_B += $v * $v;
            }
        }

        $normeA = sqrt($sommeCarre_A);
        $normeB = sqrt($sommeCarre_B);

        return ($normeA > 0 && $normeB > 0) ? $produit / ($normeA * $normeB) : 0.0;
    }

    /**
     * Découpe un texte en tokens nettoyés (sans stop-words, sans chiffres isolés).
     *
     * @return string[]
     */
    private static function tokeniser(string $texte): array
    {
        // Normalisation Unicode et mise en minuscules
        $texte = mb_strtolower($texte, 'UTF-8');

        // Suppression des URLs, emails
        $texte = preg_replace('~https?://\S+|www\.\S+|\S+@\S+~', ' ', $texte) ?? $texte;

        // Découpage sur tout ce qui n'est pas une lettre ou un chiffre
        $mots = preg_split('/[^\p{L}]+/u', $texte, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $stopWords = array_flip(self::MOTS_VIDES);

        $filtrés = [];
        foreach ($mots as $mot) {
            // Ignorer tokens trop courts ou trop longs (bruit)
            $len = mb_strlen($mot, 'UTF-8');
            if ($len < 3 || $len > 40) {
                continue;
            }
            // Ignorer stop-words
            if (isset($stopWords[$mot])) {
                continue;
            }
            $filtrés[] = $mot;
        }

        return $filtrés;
    }

    /**
     * Construit un ensemble de shingles (n-grammes de mots) indexés par leur hash.
     *
     * @param string[] $mots
     * @return array<string, true>
     */
    private static function construireShingles(array $mots): array
    {
        $n        = self::TAILLE_SHINGLE;
        $total    = count($mots);
        $shingles = [];

        $limite = min($total - $n + 1, self::MAX_SHINGLES);
        for ($i = 0; $i < $limite; $i++) {
            $shingle            = implode(' ', array_slice($mots, $i, $n));
            $shingles[$shingle] = true;
        }

        return $shingles;
    }

    /**
     * @param string[] $mots
     * @return array<string, int>
     */
    private static function compterFrequences(array $mots): array
    {
        $freq = [];
        foreach ($mots as $mot) {
            $freq[$mot] = ($freq[$mot] ?? 0) + 1;
        }
        return $freq;
    }
}
