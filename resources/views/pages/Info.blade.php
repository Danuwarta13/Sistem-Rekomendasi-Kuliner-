{{-- resources/views/info.blade.php --}}
<x-layouts.app-layout>
    <x-slot:title>Info Kuliner Kota Solo</x-slot:title>

    {{-- ===== HERO SECTION with Parallax ===== --}}
    <section class="relative h-[380px] overflow-hidden rounded-lg shadow-lg select-none mt-2">
        <img src="{{ asset('images/info/bg-kota.jpg') }}" alt="Solo Skyline" class="absolute inset-0 w-full h-full object-cover transform scale-105" data-parallax />
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative z-10 flex flex-col items-center justify-center h-full text-center text-white" data-aos="fade-down">
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-wide">Kuliner Kota Solo</h1>
            <p class="mt-3 text-lg md:text-xl font-light">“The&nbsp;Spirit&nbsp;of&nbsp;Java” – budaya, sejarah, dan cita‑rasa kuliner legendaris</p>
        </div>
    </section>

    {{-- ===== MAIN CONTENT ===== --}}
    <section class="bg-white dark:bg-gray-900 my-6 rounded-lg shadow-lg" data-aos="fade-up">
        <div class="max-w-6xl mx-auto px-6 py-12">

            {{-- Paragraf pembuka – fokus pada kuliner khas Solo --}}
            <h2 class="sr-only">Kuliner Khas Solo</h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">
                Kota Surakarta—yang lebih dikenal dengan nama <strong>Solo</strong>—tidak hanya kaya akan budaya dan sejarah, tetapi juga terkenal sebagai surga kuliner di Jawa Tengah.
                Setiap sudut kota ini menyajikan cita rasa khas yang menggugah selera, mencerminkan perpaduan budaya Jawa yang kental dengan sentuhan tradisi keraton.
                Dari <em>Serabi Notosuman</em> yang legendaris hingga <em>Timlo Solo</em> yang hangat dan gurih, ragam hidangan khas Solo hadir dari pagi hingga malam hari,
                memenuhi warung kaki lima, pasar tradisional, hingga rumah makan keluarga yang sudah berdiri puluhan tahun.
                Tak ketinggalan, sajian seperti <em>Nasi Liwet</em> yang disajikan dengan santan gurih dan aneka lauk, serta <em>Sate Buntel</em> yang kaya rempah, menjadi daya tarik utama bagi para wisatawan maupun warga lokal.
                Kuliner di Solo bukan sekadar makanan, melainkan bagian dari warisan budaya yang hidup—disajikan dengan keramahan, dinikmati dalam suasana yang bersahaja namun hangat.
            </p>


            {{-- Grid gambar + daftar kuliner --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                <div>
                    <img src="{{ asset('images/info/keraton-solo.jpg') }}" alt="Keraton Solo" class="rounded-xl shadow-md w-full transition-transform duration-300 hover:scale-105" data-aos="zoom-in">
                </div>
                <div class="flex flex-col justify-center" data-aos="fade-bottom" data-aos-delay="100">
                    <h3 class="text-2xl font-semibold text-gray-800 dark:text-white mb-4">Kuliner Khas Solo</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">
                        Beberapa hidangan legendaris yang tidak boleh terlewat:
                    </p>
                    <ul class="list-disc list-inside text-gray-700 dark:text-gray-200 space-y-1">
                        <li>Nasi Liwet – gurih santan, suwiran ayam, dan labu siam lembut</li>
                        <li>Tengkleng  – kuah rempah tulang kambing yang kaya rasa</li>
                        <li>Timlo – sup bening berisi sosis Solo, telur pindang, dan hati ayam</li>
                        <li>Serabi – panekuk mini dengan aroma pandan dan kelapa parut</li>
                        <li>Sate Buntel – daging kambing cincang dibungkus lemak, dipanggang </li>
                    </ul>
                </div>
            </div>

            {{-- Box alasan memilih kuliner Solo --}}
            <div class="bg-gray-100 dark:bg-gray-800 rounded-xl p-6 shadow-md" data-aos="flip-up">
                <h4 class="text-xl font-semibold text-gray-700 dark:text-white mb-3">Mengapa Berburu Kuliner di Solo?</h4>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Perpaduan cita rasa manis‑gurih khas Jawa, resep turun‑temurun, dan harga yang bersahabat menjadikan Solo surga
                    gastronomi di tengah Pulau Jawa. Dari warung kaki lima hingga restoran heritage, setiap suapan membawa kisah
                    sejarah dan kehangatan masyarakatnya. Aplikasi ini membantu Anda menemukan semua itu—tanpa repot!
                </p>
                <div class="mt-6 text-center">
                    <a href="{{ route('index') }}" class="inline-block px-8 py-3 bg-red-600 hover:bg-red-700 text-white text-lg font-semibold rounded-xl shadow-md transition-transform duration-300 hover:-translate-y-1">
                        Jelajahi Rekomendasi Kuliner
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== STYLES & SCRIPTS ===== --}}
    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css">
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true
        });

        // Parallax sederhana: translateY gambar hero ketika scroll
        document.addEventListener('scroll', () => {
            const img = document.querySelector('[data-parallax]');
            if (!img) return;
            const scrolled = window.scrollY;
            img.style.transform = `translateY(${scrolled * 0.2}px) scale(1.05)`;
        });

    </script>
    @endpush

</x-layouts.app-layout>
