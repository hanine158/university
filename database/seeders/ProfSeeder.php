<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prof;

class ProfSeeder extends Seeder
{
    public function run(): void
    {
        Prof::create([
            'nom' => 'Kacem',
            'prenom' => 'Sami',
            'email' => 'sami.kacem@example.com',
            'telephone' => '11112222',
        ]);

        Prof::create([
            'nom' => 'Haddad',
            'prenom' => 'Leila',
            'email' => 'leila.haddad@example.com',
            'telephone' => '33334444',
        ]);
    }
}
