<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presensi extends Model
{
    protected $table = 'presensi';
    protected $primaryKey = 'id_presensi';
    public $timestamps = true;
    protected $fillable = ['id_pegawai', 'tanggal', 'status_hadir', 'jam_masuk', 'jam_masuk_normal', 'jam_keluar', 'jam_keluar_normal', 'terlambat_menit', 'lembur_menit', 'keterangan'];
    protected $casts = [
        'tanggal' => 'date',
        'jam_masuk' => 'datetime:H:i:s',
        'jam_keluar' => 'datetime:H:i:s',
        'jam_masuk_normal' => 'datetime:H:i:s',
        'jam_keluar_normal' => 'datetime:H:i:s',
        'terlambat_menit' => 'integer',
        'lembur_menit' => 'integer',
    ];

    public $jam_masuk_normal = '08:00:00';
    public $jam_keluar_normal = '17:00:00';

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id_pegawai');
    }
}
