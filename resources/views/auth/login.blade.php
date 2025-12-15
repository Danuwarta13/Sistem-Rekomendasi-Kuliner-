<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Kuliner Solo</title>

    {{-- TailwindCSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Font (optional modern look) --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

    </style>
</head>
<body class="bg-gradient-to-br from-sky-100 to-blue-200 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-sm bg-white/80 backdrop-blur-md p-8 rounded-2xl shadow-2xl transition-all">
        <div class="text-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">Masuk</h2>
            <p class="text-sm text-gray-500 mt-1">Silakan login Menggunakan Akun Admin</p>
        </div>

        {{-- Notifikasi Error --}}
        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 text-sm">
            {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" class="space-y-5">
            @csrf

            {{-- Email Input --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75l-4.5 4.5-4.5-4.5m0-4.5l4.5 4.5 4.5-4.5" />
                        </svg>
                    </span>
                    <input type="email" name="email" id="email" required placeholder="email@example.com" class="pl-10 pr-4 py-2 w-full rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-sky-500 transition">
                </div>
            </div>

            {{-- Password Input --}}
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m0-6a3 3 0 013 3v1H9v-1a3 3 0 013-3z" />
                        </svg>
                    </span>
                    <input type="password" name="password" id="password" required placeholder="••••••••" class="pl-10 pr-4 py-2 w-full rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-sky-500 transition">
                </div>
            </div>

            {{-- Submit Button --}}
            <div>
                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-semibold py-2 rounded-lg shadow transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-md">
                    Masuk
                </button>
            </div>
        </form>

        <div class="mt-6 text-center text-sm text-gray-500">
            Kembali <a href="{{ route('index') }}" class="text-sky-600 hover:underline">Ke Halaman Utama</a>
        </div>
    </div>

</body>
</html>
