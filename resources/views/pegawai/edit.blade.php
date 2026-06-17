@extends('layouts.app')

@section('page-title', 'Edit Pegawai')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Pegawai</h2>
        
        <form action="{{ route('pegawai.update', $pegawai->id_pegawai) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="nama" class="block text-gray-700 font-semibold mb-2">Nama Pegawai *</label>
                <input type="text" id="nama" name="nama" 
                    class="w-full px-4 py-2 border @error('nama') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                    value="{{ old('nama', $pegawai->nama) }}" required>
                @error('nama')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="gelar" class="block text-gray-700 font-semibold mb-2">Gelar</label>
                <input type="text" id="gelar" name="gelar" 
                    class="w-full px-4 py-2 border @error('gelar') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                    value="{{ old('gelar', $pegawai->gelar) }}" placeholder="Contoh: D3, S1, S2">
                @error('gelar')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-6">
                <label for="id_jabatan" class="block text-gray-700 font-semibold mb-2">Jabatan *</label>
                <select id="id_jabatan" name="id_jabatan" 
                    class="w-full px-4 py-2 border @error('id_jabatan') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                    required>
                    <option value="">-- Pilih Jabatan --</option>
                    @foreach($jabatan as $j)
                        <option value="{{ $j->id_jabatan }}" @selected(old('id_jabatan', $pegawai->id_jabatan) == $j->id_jabatan)>
                            {{ $j->nama_jabatan }}
                        </option>
                    @endforeach
                </select>
                @error('id_jabatan')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded transition">
                    Update
                </button>
                <a href="{{ route('pegawai.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
