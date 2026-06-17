<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index()
    {
       
            $presensi = Presensi::with('pegawai.jabatan')
                ->orderBy('tanggal', 'desc')
                ->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Daftar data presensi berhasil diambil.',
            'data'    => $presensi
        ], 200);
    }


    public function store(Request $request)
    {

        $validated = $request->validate([
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'tanggal' => 'required|date',
            'status_hadir' => 'required|in:hadir,sakit,izin,alpha',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar' => 'nullable|date_format:H:i',
            'keterangan' => 'nullable|string|max:255',
        ]);

        if($request->jam_masuk > Presensi::$jam_masuk_normal) {
            $validated['terlambat_menit'] = (strtotime($request->jam_masuk) - strtotime(Presensi::$jam_masuk_normal)) / 60;
        }

        if($request->jam_keluar < Presensi::$jam_keluar_normal) {
            $validated['lembur_menit'] = (strtotime(Presensi::$jam_keluar_normal) - strtotime($request->jam_keluar)) / 60;
        }

        Presensi::create($validated);
        return response()->json([
            'success' => true,
            'message' => 'Presensi berhasil ditambahkan.',
            'data'    => $validated
        ], 201);
    }

    public function show(string $id)
    {
        $presensi = Presensi::findOrFail($id);
    
        
        return response()->json([
            'success' => true,
            'message' => 'Data presensi berhasil diambil.',
            'data'    => $presensi
        ], 200);
    }


    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'tanggal' => 'required|date',
            'status_hadir' => 'required|in:hadir,sakit,izin,alpha',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar' => 'nullable|date_format:H:i',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $presensi = Presensi::findOrFail($id);
        $presensi->update($validated);
        return response()->json([
            'success' => true,
            'message' => 'Presensi berhasil diperbarui.',
            'data'    => $presensi
        ], 200);
    }

    public function destroy(string $id)
    {

        $presensi = Presensi::findOrFail($id);
        $presensi->delete();
        return response()->json([
            'success' => true,
            'message' => 'Presensi berhasil dihapus.'
        ], 200);
    }
}
