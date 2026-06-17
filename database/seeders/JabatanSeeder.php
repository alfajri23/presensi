<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jabatan')->insert([
            ['nama_jabatan' => 'Manager', 'gaji_pokok' => 10000000, 'created_at' => now(), 'updated_at' => now()],
            ['nama_jabatan' => 'Supervisor', 'gaji_pokok' => 7000000, 'created_at' => now(), 'updated_at' => now()],
            ['nama_jabatan' => 'Staff', 'gaji_pokok' => 5000000, 'created_at' => now(), 'updated_at' => now()],
            ['nama_jabatan' => 'Intern', 'gaji_pokok' => 2000000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
