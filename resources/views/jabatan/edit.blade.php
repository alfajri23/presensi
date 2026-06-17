@extends('layouts.app')

@section('page-title', 'Edit Jabatan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Jabatan</h2>
        
        <form action="{{ route('jabatan.update', $jabatan->id_jabatan) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="nama_jabatan" class="block text-gray-700 font-semibold mb-2">Nama Jabatan *</label>
                <input type="text" id="nama_jabatan" name="nama_jabatan" 
                    class="w-full px-4 py-2 border @error('nama_jabatan') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                    value="{{ old('nama_jabatan', $jabatan->nama_jabatan) }}" required>
                @error('nama_jabatan')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-6">
                <label for="gaji_pokok" class="block text-gray-700 font-semibold mb-2">Gaji Pokok (Rp) *</label>
                <input type="number" id="gaji_pokok" name="gaji_pokok" 
                    class="w-full px-4 py-2 border @error('gaji_pokok') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                    value="{{ old('gaji_pokok', $jabatan->gaji_pokok) }}" min="0" step="0.01" required>
                @error('gaji_pokok')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded transition">
                    Update
                </button>
                <a href="{{ route('jabatan.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
