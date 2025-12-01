<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Salle;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        Salle::create([
            'nom' => 'A101',
            'capacite' => 30,
        ]);

        Salle::create([
            'nom' => 'B202',
            'capacite' => 25,
        ]);
    }
}
