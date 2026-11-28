<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database. Order from docs/06-DATOS-SEMILLA.md.
     */
    public function run(): void
    {
        $this->call([
            NeighborhoodSeeder::class,
            DemoScenarioSeeder::class,
            RoomieProfileSeeder::class,
        ]);
    }
}
