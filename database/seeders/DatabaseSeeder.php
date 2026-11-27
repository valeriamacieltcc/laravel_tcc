<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
                AdminSeeder::class,
                CategoriaProcedimentoSeeder::class,
                ClienteSeeder::class,
                ClienteDemonstracaoSeeder::class,
                VitrineSeeder::class,
                ProcedimentoSeeder::class,
                PostSeeder::class,
            
            
        ]);
    }
}