<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan seeder dengan urutan yang benar
        $this->call([
            RoleSeeder::class,
            AdminSeeder::class,
            PostSeeder::class,
        ]);
    }
}
