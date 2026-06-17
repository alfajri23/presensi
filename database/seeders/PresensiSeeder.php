<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PresensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('presensi')->insert([
            [
                'id_pegawai' => 1,
                'tanggal' => '2024-06-01',
                'status_hadir' => 'Hadir',
                'jam_masuk' => '08:05:00',
                'jam_masuk_normal' => '08:00:00',
                'jam_keluar' => '17:10:00',
                'jam_keluar_normal' => '17:00:00',
                'terlambat_menit' => 5,
                'lembur_menit' => 10,
                'keterangan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pegawai' => 2,
                'tanggal' => '2024-06-01',
                'status_hadir' => 'Hadir',
                'jam_masuk' => '07:55:00',
                'jam_masuk_normal' => '08:00:00',
                'jam_keluar' => '16:50:00',
                'jam_keluar_normal' => '17:00:00',
                'terlambat_menit' => 0,
                'lembur_menit' => 0,
                'keterangan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pegawai' => 3,
                'tanggal' => '2024-06-01',
                'status_hadir' => 'Sakit',
                'jam_masuk' => null,
                'jam_masuk_normal' => null,
                'jam_keluar' => null,
                'jam_keluar_normal' => null,
                'terlambat_menit' => null,
                'lembur_menit' => null,
                'keterangan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
