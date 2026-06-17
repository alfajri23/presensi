<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Kepegawaian</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-r from-blue-600 to-blue-800">
    <div class="flex justify-center items-center min-h-screen">
        <div class="bg-white rounded-lg shadow-2xl p-8 w-full max-w-md">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-blue-900 mb-2">Presensi</h1>
                <p class="text-gray-600">Sistem Manajemen Kepegawaian</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded">
                    <p class="text-red-800 font-semibold mb-2">Login Gagal:</p>
                    <ul class="text-red-700 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" id="email" name="email"
                        class="w-full px-4 py-2 border @error('email') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                        value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-gray-700 font-semibold mb-2">Password</label>
                    <input type="password" id="password" name="password"
                        class="w-full px-4 py-2 border @error('password') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:border-blue-500"
                        required>
                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded transition">
                    Login
                </button>
            </form>

            <div class="mt-6 text-center text-gray-600 text-sm">
                <p class="mb-2">Demo Credentials:</p>
                <p class="font-semibold">Admin:</p>
                <p>Email: admin@presensi.test | Password: password</p>
                <p class="font-semibold mt-3">User:</p>
                <p>Email: siti@presensi.test | Password: password</p>
            </div>
        </div>
    </div>
</body>
</html>
