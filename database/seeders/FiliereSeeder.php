<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            ['nom' => 'Informatique de Gestion',           'code' => 'IG'],
            ['nom' => 'Gestion Financière et Comptable',   'code' => 'GFC'],
            ['nom' => 'Gestion des Ressources Humaines',   'code' => 'GRH'],
            ['nom' => 'Gestion des Banques et Assurances', 'code' => 'GBA'],
            ['nom' => 'Gestion Commerciale',               'code' => 'GCO'],
            ['nom' => 'Statistique',                       'code' => 'STAT'],
            ['nom' => 'Planification',                     'code' => 'PLAN'],
            ['nom' => 'Expertise Comptable',               'code' => 'DECOGEF'],
            ['nom' => 'Transport et Logistique',           'code' => 'GTL'],
        ];

        foreach ($filieres as $f) {
            Filiere::firstOrCreate(['code' => $f['code']], $f);
        }
    }
}
