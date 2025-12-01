<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            EtudiantSeeder::class,
            ProfSeeder::class,
            SalleSeeder::class,
            CoursSeeder::class,
            EmploiSeeder::class,
        ]);
    }
}
