<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class JabatanController extends Controller
{

    public function index()
    {
        $jabatan = Jabatan::all();

        response()->json([
            'success' => true,
            'message' => 'Daftar data jabatan berhasil diambil.',
            'data'    => $jabatan
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'gaji_pokok' => 'required|numeric|min:0',
        ]);

        Jabatan::create($validated);
        return response()->json([
            'success' => true,
            'message' => 'Jabatan berhasil ditambahkan.',
            'data'    => $validated
        ], 201);
    }

    public function show(string $id)
    {
        $jabatan = Jabatan::findOrFail($id);
        return response()->json([
            'success' => true,
            'message' => 'Data jabatan berhasil diambil.',
            'data'    => $jabatan
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'gaji_pokok' => 'required|numeric|min:0',
        ]);

        $jabatan = Jabatan::findOrFail($id);
        $jabatan->update($validated);
        return response()->json([
            'success' => true,
            'message' => 'Jabatan berhasil diperbarui.',
            'data'    => $jabatan
        ], 200);
    }

    public function destroy(string $id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->delete();
        return response()->json([
            'success' => true,
            'message' => 'Jabatan berhasil dihapus.'
        ], 200);
    }
}
