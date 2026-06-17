@extends('layouts.app')

@section('page-title', 'Data Pegawai')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Daftar Pegawai</h2>
    <a href="{{ route('pegawai.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
        + Tambah Pegawai
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">No</th>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">Nama</th>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">Gelar</th>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">Jabatan</th>
                <th class="px-6 py-3 text-center text-gray-700 font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pegawai as $item)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-6 py-3">{{ $loop->iteration }}</td>
                    <td class="px-6 py-3 font-semibold text-gray-800">{{ $item->nama }}</td>
                    <td class="px-6 py-3">{{ $item->gelar ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $item->jabatan->nama_jabatan }}</td>
                    <td class="px-6 py-3 text-center">
                        <a href="{{ route('pegawai.edit', $item->id_pegawai) }}" class="text-blue-600 hover:text-blue-800 font-semibold mr-3">
                            Edit
                        </a>
                        <form action="{{ route('pegawai.destroy', $item->id_pegawai) }}" method="POST" style="display:inline;">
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
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">Tidak ada data pegawai</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
