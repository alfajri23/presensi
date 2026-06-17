<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{

    public function index()
    {
        $model = new Pegawai();
        $pegawai = Pegawai::with('jabatan')->get();

        $pegawai = $pegawai->sortBy(function($item) use ($model) {
            return array_search($item->gelar, $model->gelar_order);
        });

        foreach ($pegawai as $item) {
            $terlambat = $item->presensi()->where('status_hadir', 'hadir')->where('terlambat_menit', '>', 0)->get();
            $lembur = $item->presensi()->where('status_hadir', 'hadir')->where('lembur_menit', '>', 0)->get();
            $alpha = $item->presensi()->where('status_hadir', 'alpha')->count();

            $total_potongan = ($alpha * 100000) + ($terlambat->sum('terlambat_menit') * 2000);
            $item->total_potongan = $total_potongan;

            $item->total_lembur = $lembur->sum('lembur_menit') * 1000;

        }

        // dd($pegawai);

        return view('pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        $jabatan = Jabatan::all();
        return view('pegawai.create', compact('jabatan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:50',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
        ]);

        Pegawai::create($validated);
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $pegawai = Pegawai::with('jabatan')->findOrFail($id);
        return view('pegawai.show', compact('pegawai'));
    }

    public function edit(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $jabatan = Jabatan::all();
        return view('pegawai.edit', compact('pegawai', 'jabatan'));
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
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil dihapus');
    }
}
