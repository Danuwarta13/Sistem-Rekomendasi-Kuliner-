<x-layouts.app-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Hero Section with Search -->
    <div class="relative min-h-[450px] md:h-[550px] bg-cover bg-center flex items-center justify-center px-4 rounded-xl overflow-hidden my-2" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.4)), url('/images/bg/Bg-Kuliner.png');">
        <div class="relative z-10 w-full max-w-4xl px-6 py-8 text-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold font-inter text-white mb-3 drop-shadow-lg">Temukan Kuliner Khas Solo</h1>
            <p class="text-lg text-white/95 font-sans mb-8 max-w-2xl mx-auto drop-shadow-md">Jelajahi cita rasa autentik Solo yang memanjakan lidah Anda</p>

            <form action="{{ url('/rekomendasi-kuliner') }}" method="GET" class="w-full max-w-3xl mx-auto">
                <div class="flex flex-col sm:flex-row gap-3 mb-4">
                    <div class="relative flex-grow">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="nama" value="{{ request('nama') }}" placeholder="Cari nama kuliner..." class=" font-sans w-full pl-12 pr-6 py-4 bg-white/95 rounded-lg text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-sky-500 shadow-lg" />
                    </div>
                    <button type="submit" class="px-6 py-4 bg-sky-600 hover:bg-sky-700 text-white font-sans font-medium rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        Temukan
                    </button>
                </div>

                <div class="bg-white/90 backdrop-blur-sm p-4 rounded-lg shadow-lg">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rating Minimal</label>
                            <div class="relative">
                                <input type="text" name="rating" value="{{ request('rating') }}" list="ratingOptions" placeholder="Ketik atau pilih rating" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-sky-500 focus:border-sky-500 pr-10">
                                <datalist id="ratingOptions">
                                    <option value="">Semua Rating</option>
                                    <option value="4">⭐ 4+</option>
                                    <option value="4.1">⭐ 4.1</option>
                                    <option value="4.5">⭐ 4.5+</option>
                                </datalist>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Minimal</label>
                            <select name="harga_min" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-sky-500 focus:border-sky-500">
                                <option value="">Semua Harga</option>
                                <option value="1000" {{ request('harga_min') == '1000' ? 'selected' : '' }}>Rp1,000+</option>
                                <option value="25000" {{ request('harga_min') == '25000' ? 'selected' : '' }}>Rp25,000+</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Maksimal</label>
                            <select name="harga_max" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-sky-500 focus:border-sky-500">
                                <option value="">Semua Harga</option>
                                <option value="25000" {{ request('harga_max') == '25000' ? 'selected' : '' }}>Hingga Rp25,000</option>
                                <option value="50000" {{ request('harga_max') == '50000' ? 'selected' : '' }}>Hingga Rp50,000</option>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Section -->
    <div class="container mx-auto px-4 py-12">
        @if(isset($rekomendasi) && count($rekomendasi) > 0)
        <div class="mb-8 text-center">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Rekomendasi Kuliner Solo</h2>
            <p class="text-gray-600 mt-2">Temukan pilihan terbaik untuk pengalaman kuliner Anda</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 ">
            @foreach ($rekomendasi as $item)
            @php
            $kuliner = $item['kuliner'];
            $score = $item['score'];
            @endphp
            {{-- Card --}}
            <div class="bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2 border border-gray-100">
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

                    <!-- Recommendation Score -->
                    <div class="mt-2 bg-sky-50 px-3 py-1.5 rounded-lg text-sm text-sky-700 font-medium text-center">
                        Skor Rekomendasi: {{ number_format($score, 4) }}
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
                </div>
            </div>
            @endforeach
        </div>

        @elseif(request()->hasAny(['nama', 'rating', 'harga_min', 'harga_max']))
        <div class="text-center py-12">
            <div class="mx-auto w-24 h-24 mb-4 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-medium text-gray-700 mb-2">Tidak ada hasil ditemukan</h3>
            <p class="text-gray-500 mb-6">Coba ubah kriteria pencarian Anda</p>
            <a href="{{ url('/rekomendasi-kuliner') }}" class="px-6 py-2 bg-sky-600 hover:bg-sky-700 text-white font-medium rounded-lg inline-block transition-colors duration-300">
                Reset Pencarian
            </a>
        </div>
        @endif
    </div>
</x-layouts.app-layout>
