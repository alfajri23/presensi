@extends('layouts.app')

@section('page-title', 'Dashboard Pegawai')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <!-- Card: Data Pribadi -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Data Pribadi</h3>
        <div class="space-y-3">
            <div>
                <p class="text-sm text-gray-500">Nama</p>
                <p class="text-lg font-semibold text-gray-800">{{ $pegawai->nama }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Gelar</p>
                <p class="text-lg font-semibold text-gray-800">{{ $pegawai->gelar ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Jabatan</p>
                <p class="text-lg font-semibold text-gray-800">{{ $pegawai->jabatan->nama_jabatan }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Gaji Pokok</p>
                <p class="text-lg font-semibold text-gray-800">Rp {{ number_format($pegawai->jabatan->gaji_pokok, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Card: Presensi Hari Ini -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Status Presensi Hari Ini</h3>
        @if($presensi_hari_ini)
            <div class="bg-blue-50 border border-blue-200 rounded p-4">
                <p class="text-sm text-blue-600 mb-2">Status:</p>
                <p class="text-2xl font-bold text-blue-700">
                    @switch($presensi_hari_ini->status_hadir)
                        @case('hadir')
                            ✓ Hadir
                            @break
                        @case('sakit')
                            🤒 Sakit
                            @break
                        @case('izin')
                            📝 Izin
                            @break
                        @case('alpha')
                            ✗ Alpha
                            @break
                    @endswitch
                </p>
                @if($presensi_hari_ini->jam_masuk)
                    <p class="text-sm text-gray-600 mt-3">Jam Masuk: {{ $presensi_hari_ini->jam_masuk }}</p>
                @endif
                @if($presensi_hari_ini->jam_keluar)
                    <p class="text-sm text-gray-600">Jam Keluar: {{ $presensi_hari_ini->jam_keluar }}</p>
                @endif
                @if($presensi_hari_ini->keterangan)
                    <p class="text-sm text-gray-600 mt-3">Keterangan: {{ $presensi_hari_ini->keterangan }}</p>
                @endif
            </div>
        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
                <p class="text-yellow-700">Belum ada data presensi untuk hari ini</p>
            </div>
        @endif
    </div>
</div>

<!-- Presensi Bulanan -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Rekap Presensi Bulan Ini</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700 font-semibold">Tanggal</th>
                    <th class="px-4 py-2 text-left text-gray-700 font-semibold">Status</th>
                    <th class="px-4 py-2 text-left text-gray-700 font-semibold">Jam Masuk</th>
                    <th class="px-4 py-2 text-left text-gray-700 font-semibold">Jam Keluar</th>
                    <th class="px-4 py-2 text-left text-gray-700 font-semibold">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($presensi_bulan_ini as $presensi)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $presensi->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">
                            @switch($presensi->status_hadir)
                                @case('hadir')
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">Hadir</span>
                                    @break
                                @case('sakit')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-semibold">Sakit</span>
                                    @break
                                @case('izin')
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-semibold">Izin</span>
                                    @break
                                @case('alpha')
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-semibold">Alpha</span>
                                    @break
                            @endswitch
                        </td>
                        <td class="px-4 py-2">{{ $presensi->jam_masuk ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $presensi->jam_keluar ?? '-' }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ $presensi->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">Tidak ada data presensi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
