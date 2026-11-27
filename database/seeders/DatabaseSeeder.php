<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            CategoriaProcedimentoSeeder::class,
            ClienteSeeder::class,
            VitrineSeeder::class,
            ProcedimentoSeeder::class,
            ClienteDemonstracaoSeeder::class,
            PostSeeder::class,
            HomeConfigSeeder::class,
        ]);
    }
}
