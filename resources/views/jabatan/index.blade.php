@extends('layouts.app')

@section('page-title', 'Data Jabatan')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Daftar Jabatan</h2>
    <a href="{{ route('jabatan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
        + Tambah Jabatan
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">No</th>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">Nama Jabatan</th>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">Gaji Pokok</th>
                <th class="px-6 py-3 text-center text-gray-700 font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jabatan as $item)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-6 py-3">{{ $loop->iteration }}</td>
                    <td class="px-6 py-3 font-semibold text-gray-800">{{ $item->nama_jabatan }}</td>
                    <td class="px-6 py-3">Rp {{ number_format($item->gaji_pokok, 0, ',', '.') }}</td>
                    <td class="px-6 py-3 text-center">
                        <a href="{{ route('jabatan.edit', $item->id_jabatan) }}" class="text-blue-600 hover:text-blue-800 font-semibold mr-3">
                            Edit
                        </a>
                        <form action="{{ route('jabatan.destroy', $item->id_jabatan) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold" onclick="return confirm('Yakin ingin menghapus?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">Tidak ada data jabatan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
