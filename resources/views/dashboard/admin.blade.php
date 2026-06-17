@extends('layouts.app')

@section('page-title', 'Dashboard Admin')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card: Total Pegawai -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Pegawai</p>
                <p class="text-3xl font-bold text-gray-800">{{ $total_pegawai }}</p>
            </div>
            <div class="text-4xl text-blue-500">👥</div>
        </div>
    </div>

    <!-- Card: Total Jabatan -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Jabatan</p>
                <p class="text-3xl font-bold text-gray-800">{{ $total_jabatan }}</p>
            </div>
            <div class="text-4xl text-green-500">💼</div>
        </div>
    </div>

    <!-- Card: Presensi Hari Ini -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Presensi Hari Ini</p>
                <p class="text-3xl font-bold text-gray-800">{{ $total_presensi_hari_ini }}</p>
            </div>
            <div class="text-4xl text-orange-500">📊</div>
        </div>
    </div>

    <!-- Card: Hadir Hari Ini -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Hadir Hari Ini</p>
                <p class="text-3xl font-bold text-gray-800">{{ $hadir_hari_ini }}</p>
            </div>
            <div class="text-4xl text-red-500">✓</div>
        </div>
    </div>
</div>

<!-- Management Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Data Master Management -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Manajemen Data Master</h3>
        <div class="space-y-3">
            <a href="{{ route('jabatan.index') }}" class="block p-3 bg-blue-50 rounded hover:bg-blue-100 transition">
                <p class="font-semibold text-blue-700">Jabatan</p>
                <p class="text-sm text-blue-600">Kelola data jabatan dan gaji pokok</p>
            </a>
            <a href="{{ route('pegawai.index') }}" class="block p-3 bg-green-50 rounded hover:bg-green-100 transition">
                <p class="font-semibold text-green-700">Pegawai</p>
                <p class="text-sm text-green-600">Kelola data pegawai dan penugasan</p>
            </a>
        </div>
    </div>

    <!-- Attendance Management -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Manajemen Presensi</h3>
        <div class="space-y-3">
            <a href="{{ route('presensi.index') }}" class="block p-3 bg-orange-50 rounded hover:bg-orange-100 transition">
                <p class="font-semibold text-orange-700">Laporan Presensi</p>
                <p class="text-sm text-orange-600">Lihat laporan kehadiran seluruh pegawai</p>
            </a>
        </div>
    </div>
</div>
@endsection
