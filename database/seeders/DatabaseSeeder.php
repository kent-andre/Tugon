<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database. Every seeder here is safe to run again.
     */
    public function run(): void
    {
        $this->call([
            AccountSeeder::class,
            ConcernSeeder::class,
            BlotterSeeder::class,
            Step6Seeder::class,
        ]);
    }
}
