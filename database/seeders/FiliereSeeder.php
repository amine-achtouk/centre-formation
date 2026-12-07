<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Filiere;


class FiliereSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Filiere::create([
            'code' => 'DD',
            'nom' => 'Développement Digital',
            'description' => 'Formation orientée développement logiciel.',
        ]);

        Filiere::create([
            'code' => 'ID',
            'nom' => 'Infrastructure Digitale',
            'description' => 'Formation orientée réseaux et systèmes.',
        ]);

        Filiere::create([
            'code' => 'MV',
            'nom' => 'Mecanique de Voiture',
            'description' => 'Formation orientée pour le voiture.',
        ]);
    }
}
