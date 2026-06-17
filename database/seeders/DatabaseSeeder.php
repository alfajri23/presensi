<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed dalam urutan yang benar berdasarkan foreign key relationships
        $this->call([
            JabatanSeeder::class,
            PegawaiSeeder::class,
            UserSeeder::class,
            PresensiSeeder::class,
        ]);
    }
}
