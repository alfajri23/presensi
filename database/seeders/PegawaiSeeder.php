<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pegawai')->insert([
            ['nama' => 'Budi Santoso', 'gelar' => 'S.E', 'id_jabatan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Siti Nurhaliza', 'gelar' => 'S.T', 'id_jabatan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Ahmad Wijaya', 'gelar' => 'S.E', 'id_jabatan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Rina Dewi', 'gelar' => 'S.H', 'id_jabatan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Doni Pratama', 'gelar' => null, 'id_jabatan' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
