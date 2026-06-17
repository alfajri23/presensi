@extends('layouts.app')

@section('page-title', 'Tambah Presensi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Data Presensi</h2>
        
        <form action="{{ route('presensi.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="id_pegawai" class="block text-gray-700 font-semibold mb-2">Pegawai *</label>
                <select id="id_pegawai" name="id_pegawai" 
                    class="w-full px-4 py-2 border @error('id_pegawai') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                    required>
                    <option value="">-- Pilih Pegawai --</option>
                    @foreach($pegawai as $p)
                        <option value="{{ $p->id_pegawai }}" @selected(old('id_pegawai') == $p->id_pegawai)>
                            {{ $p->nama }} - {{ $p->jabatan->nama_jabatan }}
                        </option>
                    @endforeach
                </select>
                @error('id_pegawai')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="tanggal" class="block text-gray-700 font-semibold mb-2">Tanggal *</label>
                <input type="date" id="tanggal" name="tanggal" 
                    class="w-full px-4 py-2 border @error('tanggal') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                    value="{{ old('tanggal') }}" required>
                @error('tanggal')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="status_hadir" class="block text-gray-700 font-semibold mb-2">Status *</label>
                <select id="status_hadir" name="status_hadir" 
                    class="w-full px-4 py-2 border @error('status_hadir') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                    required>
                    <option value="">-- Pilih Status --</option>
                    <option value="hadir" @selected(old('status_hadir') == 'hadir')>Hadir</option>
                    <option value="sakit" @selected(old('status_hadir') == 'sakit')>Sakit</option>
                    <option value="izin" @selected(old('status_hadir') == 'izin')>Izin</option>
                    <option value="alpha" @selected(old('status_hadir') == 'alpha')>Alpha</option>
                </select>
                @error('status_hadir')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="jam_masuk" class="block text-gray-700 font-semibold mb-2">Jam Masuk</label>
                <input type="time" id="jam_masuk" name="jam_masuk" 
                    class="w-full px-4 py-2 border @error('jam_masuk') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                    value="{{ old('jam_masuk') }}">
                @error('jam_masuk')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="jam_keluar" class="block text-gray-700 font-semibold mb-2">Jam Keluar</label>
                <input type="time" id="jam_keluar" name="jam_keluar" 
                    class="w-full px-4 py-2 border @error('jam_keluar') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                    value="{{ old('jam_keluar') }}">
                @error('jam_keluar')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-6">
                <label for="keterangan" class="block text-gray-700 font-semibold mb-2">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="3"
                    class="w-full px-4 py-2 border @error('keterangan') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                    placeholder="Contoh: Sakit demam, Izin mengurus keperluan pribadi, dll">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded transition">
                    Simpan
                </button>
                <a href="{{ route('presensi.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
