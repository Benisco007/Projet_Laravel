<?php

namespace Database\Seeders;

use App\Models\Binome;
use App\Models\User;
use Illuminate\Database\Seeder;

class BinomeSeeder extends Seeder
{
    public function run(): void
    {
        // Binôme de test au sein de la MÊME filière (IG) :
        // Emmanuel HOUNTONDJI (10204422, IG) + Marc AGBOSSOU (10204451, IG)
        $etudiant1 = User::where('matricule', '10204422')->first();
        $etudiant2 = User::where('matricule', '10204451')->first();

        if ($etudiant1 && $etudiant2) {
            Binome::firstOrCreate([
                'etudiant1_id'     => $etudiant1->id,
                'etudiant2_id'     => $etudiant2->id,
                'annee_academique' => '2024-2025',
            ]);
        }
    }
}
