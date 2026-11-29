<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            FiliereSeeder::class, // OBLIGATOIREMENT en premier
            UserSeeder::class,
            BinomeSeeder::class,
        ]);
    }
}
