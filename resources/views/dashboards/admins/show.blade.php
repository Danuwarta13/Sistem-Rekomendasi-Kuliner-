<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    @vite('public/css/style.css')
</head>
<body>
    <div class="fixed inset-0 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm z-50 transition-opacity duration-300" id="eventModal">
        <div class="modal-dialog modal-dialog-scrollable modal-lg no-scrollbar relative flex w-full max-w-[700px] flex-col overflow-y-auto rounded-3xl bg-white p-6 lg:p-11 dark:bg-gray-900">
            {{-- <div class="relative w-full max-w-2xl bg-white rounded-xl shadow-2xl overflow-hidden dark:bg-gray-800"> --}}
            <!-- Close button -->
            <a href="{{ route('admin.index') }}" class="absolute top-4 left-4 z-10 flex items-center justify-center w-8 h-8 rounded-full bg-white/80 text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors dark:bg-gray-700/80 dark:text-gray-300 dark:hover:bg-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>

            <!-- Image with rating -->
            <div class="relative h-48 overflow-hidden">
                <img class="w-full h-full object-cover transition-transform duration-500 hover:scale-105" src="{{ $kuliner->foto_url }}" alt="{{ $kuliner->nama }}">
                <div class="absolute top-3 right-3 flex flex-col items-end gap-1">
                    <div class="bg-white/90 px-2 py-1 rounded-full shadow flex items-center">
                        <span class="text-yellow-500 mr-1">★</span>
                        <span class="text-sm font-medium">{{ $kuliner->rating }}</span>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-5">
                <!-- Name & Category -->
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-xl font-bold text-gray-800 line-clamp-1">{{ $kuliner->nama }}</h3>
                    <span class="bg-sky-100 text-sky-800 text-xs font-medium px-2 py-1 rounded-full whitespace-nowrap">
                        {{ Str::ucfirst($kuliner->kategori) }}
                    </span>
                </div>

                <!-- Location -->
                <div class="flex items-center text-gray-600 mb-3">
                    <svg class="w-5 h-5 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="text-sm line-clamp-1">{{ $kuliner->lokasi }}</span>
                </div>

                <!-- Price & Hours -->
                <div class="grid grid-cols-2 gap-3 text-sm mb-3">
                    <div class="bg-gray-50 p-2 rounded-lg">
                        <p class="text-gray-500 text-xs">Harga</p>
                        <p class="font-medium text-sky-600">
                            Rp{{ number_format($kuliner->harga_min) }} - Rp{{ number_format($kuliner->harga_max) }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-2 rounded-lg">
                        <p class="text-gray-500 text-xs">Jam Operasional</p>
                        <p class="font-medium">
                            {{ \Carbon\Carbon::createFromFormat('H:i:s', $kuliner->waktu_buka)->format('H.i') }} WIB - {{ \Carbon\Carbon::createFromFormat('H:i:s', $kuliner->waktu_tutup)->format('H.i') }} WIB
                        </p>
                    </div>
                </div>

                <!-- Map Link & Pesan -->
                <div class="mt-4 flex gap-2">
                    <a href="{{ $kuliner->maps_link }}" target="_blank" class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sky-600 hover:bg-sky-700 hover:border-sky-200 hover:text-white transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        Lihat di Maps
                    </a>

                    @if ($kuliner->link_pesan)
                    <a href="{{ $kuliner->link_pesan }}" target="_blank" class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sky-600 hover:bg-green-700 hover:border-green-200 hover:text-white transition-colors duration-300">
                        Pesan Sekarang
                    </a>
                    @endif
                </div>
                {{-- </div> --}}
            </div>
        </div>
    </div>
</body>
</html>
