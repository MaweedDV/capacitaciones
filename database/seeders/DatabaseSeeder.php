<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CatalogosSeeder::class,
            AdministradorSeeder::class,
        ]);

        if (filter_var(env('SEED_DEMO_FUNCIONARIOS', false), FILTER_VALIDATE_BOOLEAN)) {
            $this->call(FuncionariosPruebaSeeder::class);
        }
    }
}
