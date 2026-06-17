<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{

    public function index()
    {
        $pegawai = Pegawai::with('jabatan')->get();
        return response()->json([
            'success' => true,
            'message' => 'Data pegawai berhasil diambil.',
            'data'    => $pegawai
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:50',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
        ]);

        Pegawai::create($validated);
        return response()->json([
            'success' => true,
            'message' => 'Pegawai berhasil ditambahkan.',
            'data'    => $validated
        ], 201);
    }

    public function show(string $id)
    {
        $pegawai = Pegawai::with('jabatan')->findOrFail($id);
        return response()->json([
            'success' => true,
            'message' => 'Data pegawai berhasil diambil.',
            'data'    => $pegawai
        ], 200);
    }


    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:50',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
        ]);

        $pegawai = Pegawai::findOrFail($id);
        $pegawai->update($validated);
        return response()->json([
            'success' => true,
            'message' => 'Pegawai berhasil diperbarui.',
            'data'    => $pegawai
        ], 200);
    }

    public function destroy(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();
        return response()->json([
            'success' => true,
            'message' => 'Pegawai berhasil dihapus.'
        ], 200);
    }
}
