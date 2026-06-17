@extends('layouts.app')

@section('page-title', auth()->user()->role === 'admin' ? 'Laporan Presensi' : 'Presensi Saya')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">
        @if(auth()->user()->role === 'admin')
            Laporan Presensi Seluruh Pegawai
        @else
            Presensi Saya
        @endif
    </h2>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('presensi.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
            + Tambah Presensi
        </a>
    @endif
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">Tanggal</th>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">
                    @if(auth()->user()->role === 'admin')
                        Pegawai
                    @else
                        Nama
                    @endif
                </th>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">Status</th>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">Jam Masuk</th>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">Jam Keluar</th>
                <th class="px-6 py-3 text-left text-gray-700 font-semibold">Keterangan</th>
                @if(auth()->user()->role === 'admin')
                    <th class="px-6 py-3 text-center text-gray-700 font-semibold">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($presensi as $item)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-6 py-3">{{ $item->tanggal->format('d/m/Y') }}</td>
                    <td class="px-6 py-3">{{ $item->pegawai->nama }}</td>
                    <td class="px-6 py-3">
                        @switch($item->status_hadir)
                            @case('hadir')
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded text-xs font-semibold">Hadir</span>
                                @break
                            @case('sakit')
                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded text-xs font-semibold">Sakit</span>
                                @break
                            @case('izin')
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded text-xs font-semibold">Izin</span>
                                @break
                            @case('alpha')
                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded text-xs font-semibold">Alpha</span>
                                @break
                        @endswitch
                    </td>
                    <td class="px-6 py-3">{{ $item->jam_masuk ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $item->jam_keluar ?? '-' }}</td>
                    <td class="px-6 py-3 text-gray-600 text-sm">{{ $item->keterangan ?? '-' }}</td>
                    @if(auth()->user()->role === 'admin')
                        <td class="px-6 py-3 text-center">
                            <a href="{{ route('presensi.edit', $item->id_presensi) }}" class="text-blue-600 hover:text-blue-800 font-semibold mr-3">
                                Edit
                            </a>
                            <form action="{{ route('presensi.destroy', $item->id_presensi) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold" onclick="return confirm('Yakin ingin menghapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? '7' : '6' }}" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada data presensi
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
