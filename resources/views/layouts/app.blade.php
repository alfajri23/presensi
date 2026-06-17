<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Manajemen Kepegawaian')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-blue-900 text-white">
            <div class="p-6 border-b border-blue-800">
                <h1 class="text-xl font-bold">Presensi</h1>
                <p class="text-sm text-blue-300">Sistem Manajemen Kepegawaian</p>
            </div>
            
            <nav class="p-4">
                <ul class="space-y-2">
                    @auth
                        <li>
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-blue-800 transition">
                                Dashboard
                            </a>
                        </li>

                        @if(auth()->user()->role === 'admin')
                            <li class="border-t border-blue-800 pt-4 mt-4">
                                <p class="px-4 py-2 text-xs font-semibold text-blue-300">DATA MASTER</p>
                            </li>
                            <li>
                                <a href="{{ route('jabatan.index') }}" class="block px-4 py-2 rounded hover:bg-blue-800 transition">
                                    Jabatan
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('pegawai.index') }}" class="block px-4 py-2 rounded hover:bg-blue-800 transition">
                                    Pegawai
                                </a>
                            </li>
                            <li class="border-t border-blue-800 pt-4 mt-4">
                                <p class="px-4 py-2 text-xs font-semibold text-blue-300">LAPORAN</p>
                            </li>
                            <li>
                                <a href="{{ route('presensi.index') }}" class="block px-4 py-2 rounded hover:bg-blue-800 transition">
                                    ✓ Presensi
                                </a>
                            </li>
                        @else
                            <li class="border-t border-blue-800 pt-4 mt-4">
                                <p class="px-4 py-2 text-xs font-semibold text-blue-300">DATA SAYA</p>
                            </li>
                            <li>
                                <a href="{{ route('presensi.index') }}" class="block px-4 py-2 rounded hover:bg-blue-800 transition">
                                    ✓ Presensi Saya
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Navbar -->
            <header class="bg-white shadow">
                <div class="px-6 py-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    </div>
                    @auth
                        <div class="flex items-center space-x-4">
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">
                                    @if(auth()->user()->role === 'admin')
                                        Administrator
                                    @else
                                        Pegawai
                                    @endif
                                </p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>
            </header>

            <!-- Flash Messages -->
            @if ($errors->any())
                <div class="mx-6 mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <p class="font-semibold text-red-800 mb-2">Terjadi Kesalahan:</p>
                    <ul class="text-red-700 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mx-6 mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-green-800 font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Content Area -->
            <main class="flex-1 overflow-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @yield('scripts')
</body>
</html>
