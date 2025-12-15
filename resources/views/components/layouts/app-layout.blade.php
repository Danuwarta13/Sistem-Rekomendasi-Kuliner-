<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- Tailwindcss --}}
    @vite('resources/css/app.css')
    {{-- AlpineJS --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- CSS --}}
    <link rel="stylesheet" href="/css/app.css">

    <title>{{ $title }}</title>
    @stack('styles')
</head>
<body class="h-full">
    {{-- Navbar --}}
    <x-navigations.navbar></x-navigations.navbar>
    {{-- End Navbar --}}

    {{-- Konten --}}
    <main>
        <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
            {{-- isi kontent --}}
            {{ $slot }}
        </div>
    </main>
    {{-- End Konten --}}


    {{-- Js --}}
    <script src="/js/app.js"></script>
    @stack('scripts')
</body>
</html>
