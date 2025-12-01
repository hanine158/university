<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Etudiant;

class EtudiantSeeder extends Seeder
{
    public function run(): void
    {
        Etudiant::create([
            'nom' => 'Moussi',
            'prenom' => 'Hanine',
            'email' => 'hanine.moussi@example.com',
            'telephone' => '12345678',
        ]);

        Etudiant::create([
            'nom' => 'Ben Ali',
            'prenom' => 'Ahmed',
            'email' => 'ahmed.benali@example.com',
            'telephone' => '87654321',
        ]);
    }
}
