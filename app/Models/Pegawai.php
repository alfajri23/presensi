<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id_pegawai';
    public $timestamps = true;
    protected $fillable = ['nama', 'gelar', 'id_jabatan'];

    public $gelar_order = ['D3', 'S1', 'S2'];

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan');
    }

    public function user(): HasMany
    {
        return $this->hasMany(User::class, 'id_pegawai', 'id_pegawai');
    }

    public function presensi(): HasMany
    {
        return $this->hasMany(Presensi::class, 'id_pegawai', 'id_pegawai')->whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year);
    }
}
