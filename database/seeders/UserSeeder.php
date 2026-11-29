<?php

namespace Database\Seeders;

use App\Models\Filiere;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // --- Comptes système ---

        User::create([
            'name'     => 'Administrateur',
            'email'    => 'admin@eneam.bj',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Bibliothécaire ENEAM',
            'email'    => 'validateur@eneam.bj',
            'password' => Hash::make('password123'),
            'role'     => 'validateur',
        ]);

        User::create([
            'name'     => 'Jean KOUASSI',
            'email'    => 'lecteur@eneam.bj',
            'password' => Hash::make('password123'),
            'role'     => 'lecteur',
        ]);

        User::create([
            'name'     => 'Visiteur Externe',
            'email'    => 'externe@eneam.bj',
            'password' => Hash::make('password123'),
            'role'     => 'externe',
        ]);

        // --- 6 Étudiants en Informatique de Gestion (IG) pour tester les binômes ---
        $etudiantsIG = [
            [
                'filiere'   => 'IG',
                'name'      => 'Emmanuel HOUNTONDJI',
                'email'     => 'etudiant.ig@eneam.bj',
                'matricule' => '10204422',
            ],
            [
                'filiere'   => 'IG',
                'name'      => 'Marc AGBOSSOU',
                'email'     => 'etudiant.ig2@eneam.bj',
                'matricule' => '10204451',
            ],
            [
                'filiere'   => 'IG',
                'name'      => 'Sidoine KPADONOU',
                'email'     => 'etudiant.ig3@eneam.bj',
                'matricule' => '10204452',
            ],
            [
                'filiere'   => 'IG',
                'name'      => 'Bérénice DOSSOU',
                'email'     => 'etudiant.ig4@eneam.bj',
                'matricule' => '10204453',
            ],
            [
                'filiere'   => 'IG',
                'name'      => 'Kevin TCHIBOZO',
                'email'     => 'etudiant.ig5@eneam.bj',
                'matricule' => '10204454',
            ],
            [
                'filiere'   => 'IG',
                'name'      => 'Anicet GOMEZ',
                'email'     => 'etudiant.ig6@eneam.bj',
                'matricule' => '10204455',
            ],
        ];

        // --- Étudiants des autres filières ENEAM ---
        $autresEtudiants = [
            [
                'filiere'   => 'GFC',
                'name'      => 'Rosine ADJOVI',
                'email'     => 'etudiant.gfc@eneam.bj',
                'matricule' => '10204423',
            ],
            [
                'filiere'   => 'GRH',
                'name'      => 'Fidèle AZONHOUMON',
                'email'     => 'etudiant.grh@eneam.bj',
                'matricule' => '10204424',
            ],
            [
                'filiere'   => 'GBA',
                'name'      => 'Nadège HOUNSOU',
                'email'     => 'etudiant.gba@eneam.bj',
                'matricule' => '10204425',
            ],
            [
                'filiere'   => 'GCO',
                'name'      => 'Roméo AGOSSOU',
                'email'     => 'etudiant.gco@eneam.bj',
                'matricule' => '10204426',
            ],
            [
                'filiere'   => 'STAT',
                'name'      => 'Clarisse ZINSOU',
                'email'     => 'etudiant.stat@eneam.bj',
                'matricule' => '10204427',
            ],
            [
                'filiere'   => 'PLAN',
                'name'      => 'Boris DANSOU',
                'email'     => 'etudiant.plan@eneam.bj',
                'matricule' => '10204428',
            ],
            [
                'filiere'   => 'DECOGEF',
                'name'      => 'Stéphanie VODOUNOU',
                'email'     => 'etudiant.decogef@eneam.bj',
                'matricule' => '10204429',
            ],
            [
                'filiere'   => 'GTL',
                'name'      => 'Fatoumata BELLO',
                'email'     => 'etudiant.gtl@eneam.bj',
                'matricule' => '10204431',
            ],
        ];

        $tousEtudiants = array_merge($etudiantsIG, $autresEtudiants);

        foreach ($tousEtudiants as $data) {
            $filiere = Filiere::where('code', $data['filiere'])->first()
                    ?? Filiere::where('code', 'GC')->first();

            User::create([
                'name'       => $data['name'],
                'email'      => $data['email'],
                'password'   => Hash::make('password123'),
                'role'       => 'etudiant',
                'matricule'  => $data['matricule'],
                'filiere_id' => $filiere?->id,
            ]);
        }
    }
}
