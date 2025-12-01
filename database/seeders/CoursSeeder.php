<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cours;
use App\Models\Prof;

class CoursSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer un professeur
        $prof1 = Prof::first();
        $prof2 = Prof::skip(1)->first();

        Cours::create([
            'nom' => 'Mathématiques',
            'prof_id' => $prof1->id,
        ]);

        Cours::create([
            'nom' => 'Physique',
            'prof_id' => $prof2->id,
        ]);
    }
}
