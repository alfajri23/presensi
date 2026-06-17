<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('presensi', function (Blueprint $table) {
            $table->time('jam_masuk_normal')->nullable()->after('jam_keluar');
            $table->time('jam_keluar_normal')->nullable()->after('jam_masuk_normal');
            $table->integer('terlambat_menit')->nullable()->after('jam_keluar_normal');
            $table->integer('lembur_menit')->nullable()->after('terlambat_menit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presensi', function (Blueprint $table) {
            $table->dropColumn(['jam_masuk_normal', 'jam_keluar_normal', 'terlambat_menit', 'lembur_menit']);
        });
    }
};
