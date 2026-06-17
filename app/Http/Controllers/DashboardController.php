<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\Pegawai;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $total_pegawai = Pegawai::count();
            $total_jabatan = Jabatan::count();
            $total_presensi_hari_ini = Presensi::whereDate('tanggal', today())->count();
            $hadir_hari_ini = Presensi::whereDate('tanggal', today())
                ->where('status_hadir', 'hadir')
                ->count();

            return view('dashboard.admin', compact(
                'total_pegawai',
                'total_jabatan',
                'total_presensi_hari_ini',
                'hadir_hari_ini'
            ));
        } else {
            $pegawai = auth()->user()->pegawai;
            $presensi_hari_ini = Presensi::where('id_pegawai', $pegawai->id_pegawai)
                ->whereDate('tanggal', today())
                ->first();
            $presensi_bulan_ini = Presensi::where('id_pegawai', $pegawai->id_pegawai)
                ->whereMonth('tanggal', today()->month)
                ->whereYear('tanggal', today()->year)
                ->get();

            return view('dashboard.user', compact('pegawai', 'presensi_hari_ini', 'presensi_bulan_ini'));
        }
    }
}
