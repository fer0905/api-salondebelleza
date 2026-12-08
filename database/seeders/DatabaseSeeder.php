<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            EstilistaSeeder::class,
            ClienteSeeder::class,
            ServicioSeeder::class,
            CitaSeeder::class,
        ]);
    }
}