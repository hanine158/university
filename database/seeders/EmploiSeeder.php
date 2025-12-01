<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Emploi;
use App\Models\Cours;
use App\Models\Salle;

class EmploiSeeder extends Seeder
{
    public function run(): void
    {
        $cours1 = Cours::first();
        $cours2 = Cours::skip(1)->first();

        $salle1 = Salle::first();
        $salle2 = Salle::skip(1)->first();

        Emploi::create([
            'cours_id' => $cours1->id,
            'salle_id' => $salle1->id,
            'jour' => 'Lundi',
            'heure_debut' => '08:00',
            'heure_fin' => '10:00',
        ]);

        Emploi::create([
            'cours_id' => $cours2->id,
            'salle_id' => $salle2->id,
            'jour' => 'Mardi',
            'heure_debut' => '10:00',
            'heure_fin' => '12:00',
        ]);
    }
}
