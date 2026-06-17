<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class PresensiController extends Controller
{

    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $presensi = Presensi::with('pegawai.jabatan')
                ->orderBy('tanggal', 'desc')
                ->get();
        } else {
            $presensi = Presensi::where('id_pegawai', auth()->user()->id_pegawai)
                ->with('pegawai.jabatan')
                ->orderBy('tanggal', 'desc')
                ->get();
        }
        return view('presensi.index', compact('presensi'));
    }

    public function create()
    {
        if (auth()->user()->role === 'admin') {
            $pegawai = Pegawai::all();
            return view('presensi.create', compact('pegawai'));
        }
        abort(403);
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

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
        return redirect()->route('presensi.index')->with('success', 'Presensi berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $presensi = Presensi::findOrFail($id);
        
        if (auth()->user()->role !== 'admin' && auth()->user()->id_pegawai !== $presensi->id_pegawai) {
            abort(403);
        }
        
        return view('presensi.show', compact('presensi'));
    }

    public function edit(string $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        
        $presensi = Presensi::findOrFail($id);
        $pegawai = Pegawai::all();
        return view('presensi.edit', compact('presensi', 'pegawai'));
    }

    public function update(Request $request, string $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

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
        return redirect()->route('presensi.index')->with('success', 'Presensi berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $presensi = Presensi::findOrFail($id);
        $presensi->delete();
        return redirect()->route('presensi.index')->with('success', 'Presensi berhasil dihapus');
    }
}
