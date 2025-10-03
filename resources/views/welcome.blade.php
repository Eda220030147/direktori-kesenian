<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Direktori Kesenian Nusantara</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Memuat font Inter (untuk teks) dan Playfair Display (untuk judul) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,600&display=swap" rel="stylesheet">

    {{-- Menambahkan CDN Flowbite JS di <head> untuk memastikan skrip tersedia lebih awal --}}
    <script src="https://unpkg.com/flowbite@1.4.0/dist/flowbite.js"></script>

    <style>
        .font-sans { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>

</head>
<body class="bg-white font-sans text-gray-800">

    {{-- Navbar Baru (Tema Terang dengan Aksen Merah) --}}
    <header class="bg-white/80 backdrop-blur-sm shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex items-center justify-between">
            <a href="#" class="flex items-center space-x-3">
                <span class="text-2xl font-bold font-serif text-gray-800">Direktori <span class="text-red-600">Kesenian</span></span>
            </a>
            <div class="hidden md:flex items-center space-x-8 text-sm font-semibold text-gray-600">
                <a href="#" class="text-red-600">Beranda</a>
                <a href="#galeri" class="hover:text-red-600 transition-colors">Galeri</a>
                <a href="#" class="hover:text-red-600 transition-colors">Tentang Kami</a>
                <a href="#" class="ml-4 px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-100 transition-colors">
                    Masuk
                </a>
            </div>
        </nav>
    </header>

   
    <div class="relative h-screen -mt-[100x]">
    <!-- Gambar background -->
    <img src="{{ asset('images/ogoh-ogoh.svg') }}" 
     alt="Budaya Bali" 
     class="absolute inset-0 w-full h-full object-cover" />

    <!-- Overlay gradient putih -->
    <div class="absolute inset-0 bg-gradient-to-t from-white via-white/70 to-transparent"></div>

    <!-- Konten Hero -->
    <div class="relative z-10 h-full flex flex-col items-center justify-center text-white text-center px-4">
        <h1 class="text-5xl md:text-7xl font-bold tracking-tight max-w-4xl leading-tight font-serif text-gray-100">
            Direktori Kebudayaan
        </h1>
        <h1 class="text-5xl md:text-7xl font-bold tracking-tight max-w-4xl leading-tight font-serif text-gray-100">
            Kabupaten Badung
        </h1>

        <!-- Search Bar -->
        <div class="mt-12 w-full max-w-2xl">
            <form action="#" method="GET" class="relative">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                    <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" 
                         fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" 
                               d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="search" name="search" 
                       class="w-full py-4 pl-14 pr-5 bg-white border-2 border-transparent rounded-full text-lg text-gray-900 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-red-500 transition-all duration-200 shadow-lg" 
                       placeholder="Cari Kesenian...">
            </form>
        </div>
    </div>
</div>


   
<section id="galeri" class="w-full bg-white pb-24 text-gray-800">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold font-serif text-gray-900">Galeri Pilihan</h2>
                
                {{-- ORNAMEN BALI --}}
                <div class="flex justify-center mt-4 mb-3">
                    <svg width="280" height="40" viewBox="0 0 400 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="balinese-gold" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" style="stop-color:#B8860B;" />
                                <stop offset="50%" style="stop-color:#FFD700;" />
                                <stop offset="100%" style="stop-color:#B8860B;" />
                            </linearGradient>
                        </defs>
                        {{-- Bagian Kiri --}}
                        <path d="M200 25 C 150 10, 120 45, 50 40 Q 20 38, 5 25" stroke="url(#balinese-gold)" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M50 40 C 60 20, 90 20, 100 35" stroke="url(#balinese-gold)" stroke-width="2" stroke-linecap="round"/>
                        <path d="M100 35 Q 105 45, 95 48" stroke="url(#balinese-gold)" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M150 18 C 140 30, 125 35, 120 42" stroke="url(#balinese-gold)" stroke-width="2" stroke-linecap="round"/>
                        
                        {{-- Bagian Tengah --}}
                        <path d="M200 25 C 190 35, 195 45, 200 50 C 205 45, 210 35, 200 25" stroke="url(#balinese-gold)" stroke-width="2"/>
                        <circle cx="200" cy="22" r="3" fill="url(#balinese-gold)"/>

                        {{-- Bagian Kanan (Cerminan dari Bagian Kiri) --}}
                        <path d="M200 25 C 250 10, 280 45, 350 40 Q 380 38, 395 25" stroke="url(#balinese-gold)" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M350 40 C 340 20, 310 20, 300 35" stroke="url(#balinese-gold)" stroke-width="2" stroke-linecap="round"/>
                        <path d="M300 35 Q 295 45, 305 48" stroke="url(#balinese-gold)" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M250 18 C 260 30, 275 35, 280 42" stroke="url(#balinese-gold)" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>

                <p class="mt-2 text-gray-600">Kategori kesenian yang paling banyak dicari.</p>
            </div>

            {{-- Filter Kategori --}}
            <div class="mb-12 overflow-x-auto pb-4">
                <div class="flex justify-center space-x-3">
                    <a href="#" class="whitespace-nowrap rounded-full bg-red-600 px-5 py-2 text-sm font-semibold text-white shadow-md transition-colors hover:bg-red-700">Semua</a>
                    <a href="#" class="whitespace-nowrap rounded-full border border-gray-300 px-5 py-2 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-100 hover:border-gray-400">Seni Tari</a>
                    <a href="#" class="whitespace-nowrap rounded-full border border-gray-300 px-5 py-2 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-100 hover:border-gray-400">Seni Rupa</a>
                    <a href="#" class="whitespace-nowrap rounded-full border border-gray-300 px-5 py-2 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-100 hover:border-gray-400">Seni Musik</a>
                </div>
            </div>

            {{-- Grid Kartu Kesenian --}}
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3 mx-4">
                {{-- Kartu 1 --}}
                <div class="group overflow-hidden rounded-lg bg-white border border-gray-200 transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                    <img src="https://awsimages.detik.net.id/community/media/visual/2022/07/03/ilustrasi-jadwal-pesta-kesenian-bali-pkb-selasa-5-juli-2022_169.jpeg?w=1200" alt="Tari Kecak" class="h-56 w-full object-cover transition-transform duration-300 group-hover:scale-105">
                    <div class="p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-gray-900 font-serif">Tari Kecak</h3>
                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">Seni Tari</span>
                        </div>
                        <p class="mt-2 text-sm text-gray-600 line-clamp-2">Pertunjukan drama-tari khas Bali yang menceritakan kisah Ramayana.</p>
                    </div>
                </div>
                {{-- Kartu 2 --}}
                <div class="group overflow-hidden rounded-lg bg-white border border-gray-200 transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                    <img src="https://img.antarafoto.com/cache/1200x800/2022/06/12/pawai-pesta-kesenian-bali-ke-44-10deh-dom.jpg" alt="Batik" class="h-56 w-full object-cover transition-transform duration-300 group-hover:scale-105">
                    <div class="p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-gray-900 font-serif">Batik</h3>
                            <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-800">Seni Kriya</span>
                        </div>
                        <p class="mt-2 text-sm text-gray-600 line-clamp-2">Kain tradisional Indonesia yang dilukis menggunakan canting dan lilin malam.</p>
                    </div>
                </div>
                {{-- Kartu 3 --}}
                <div class="group overflow-hidden rounded-lg bg-white border border-gray-200 transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                    <img src="https://www.rentalmobilbali.net/wp-content/uploads/2016/11/Harga-Tiket-Barong-Dance-Batubulan-Bali-Feature-Image.jpg" alt="Wayang Kulit" class="h-56 w-full object-cover transition-transform duration-300 group-hover:scale-105">
                    <div class="p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-gray-900 font-serif">Wayang Kulit</h3>
                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">Seni Teater</span>
                        </div>
                        <p class="mt-2 text-sm text-gray-600 line-clamp-2">Seni pertunjukan drama tradisional yang dimainkan oleh seorang dalang.</p>
                    </div>
                </div>
                {{-- Kartu 4-6 (Dihapus karena duplikasi kode, pertahankan hanya satu set jika isinya sama) --}}
            </div>
            
            <div class="text-center mt-12">
                 <a href="#galeri" class="inline-block rounded-lg bg-gray-200 px-8 py-3 text-lg font-bold text-gray-700 shadow-lg transition hover:bg-gray-300">
                    Lihat Semua Kesenian
                </a>
            </div>

        </div>
    </section>

    

    <section class="w-full bg-gray-50 py-24">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                {{-- Kolom Kiri: Gambar Sederhana --}}
                <div class="relative flex justify-center lg:justify-start">
                    <div class="absolute -top-8 -left-8 w-64 h-64 border-4 border-red-200 rounded-lg -z-0 hidden lg:block"></div>
                    {{-- Sesuaikan path gambar Anda --}}
                    <img src="/images/ukir.png" alt="Ilustrasi Ukiran" class="relative z-10 w-full max-w-md rounded-lg shadow-xl">
                </div>

                {{-- Kolom Kanan: Teks Penjelasan --}}
                <div class="relative">
                    <h2 class="text-4xl font-bold font-serif text-gray-900 leading-tight">Mendigitalkan Warisan Budaya dengan Mudah</h2>
                    <ul class="mt-6 space-y-4 text-gray-600">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-red-600 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            <span>Platform pendaftaran karya seni yang **terstruktur** dan mudah diakses oleh seniman.</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-red-600 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            <span>Sistem **kurasi dan validasi** untuk memastikan keaslian dan kualitas data kebudayaan.</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-red-600 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                            <span>Siap digunakan oleh dinas kebudayaan dengan **integrasi minimal**.</span>
                        </li>
                    </ul>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="#" class="px-8 py-3 bg-red-600 text-white font-semibold rounded-lg shadow-lg hover:bg-red-700 transition-colors">
                            Lihat Fitur
                        </a>
                        <a href="#" class="px-8 py-3 bg-white text-gray-700 font-semibold rounded-lg border border-gray-300 hover:bg-gray-100 transition-colors">
                            Dokumentasi
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="w-full bg-white py-24">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                {{-- Kolom Kiri: Video Embed --}}
                <div class="aspect-video rounded-xl overflow-hidden shadow-2xl">
                    <iframe 
                        src="https://www.youtube.com/embed/6jQ5mDEBT7E" 
                        title="YouTube video player" 
                        class="w-full h-full"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div> 

                {{-- Kolom Kanan: Teks --}}
                <div class="text-center lg:text-left">
                    <h2 class="text-4xl font-bold tracking-tight font-serif text-gray-900">Menyelami Keindahan Melalui Gerak dan Nada</h2>
                    <p class="mt-4 text-lg text-gray-600">Setiap tarian, lukisan, dan alunan musik adalah sebuah cerita. Saksikan bagaimana para seniman Nusantara menuangkan jiwa mereka ke dalam mahakarya yang tak lekang oleh waktu.</p>
                    <a href="#" class="mt-8 inline-block rounded-lg bg-red-600 px-8 py-3 text-lg font-bold text-white shadow-lg shadow-red-500/30 transition hover:bg-red-700 transform hover:scale-105">
                        Lihat Galeri Video
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-gray-50 py-24">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

                {{-- Kolom Kiri: Testimonial --}}
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6 font-serif">Apa Kata Seniman Hebat?</h2>
                    <blockquote class="text-xl italic text-gray-700 leading-relaxed mb-6 border-l-4 border-red-600 pl-4">
                         "Platform ini adalah terobosan. Ini membantu generasi muda untuk menemukan dan menghargai warisan kita. Sebuah langkah penting dalam mendokumentasikan kebudayaan."
                    </blockquote>

                    <div>
                        <p class="font-semibold text-gray-900">I Nyoman Nuarta</p>
                        <p class="text-sm text-gray-500">Maestro Patung dan Seniman Nasional</p>
                    </div>

                    {{-- Avatar List --}}
                    <div class="flex mt-6 -space-x-2">
                        <img src="{{ asset('images/user1.jpg') }}" alt="User 1"
                             class="w-10 h-10 rounded-full border-2 border-white shadow">
                        <img src="{{ asset('images/user2.jpg') }}" alt="User 2"
                             class="w-10 h-10 rounded-full border-2 border-white shadow">
                        <img src="{{ asset('images/nuarta.jpg') }}" alt="User 3"
                             class="w-10 h-10 rounded-full border-2 border-red-600 shadow-md">
                        <div class="w-10 h-10 rounded-full bg-gray-200 border-2 border-white flex items-center justify-center text-xs font-semibold text-gray-700">
                            +12
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Foto --}}
                <div class="flex justify-center lg:justify-end">
                    {{-- Sesuaikan path gambar Anda --}}
                    <img src="{{ asset('images/nuarta.jpg') }}" 
                         alt="Foto I Nyoman Nuarta"
                         class="w-80 h-80 object-cover rounded-2xl shadow-xl transform rotate-3 hover:rotate-0 transition-transform duration-300">
                </div>

            </div>
        </div>
    </section>

    <section class="w-full bg-white py-24">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold tracking-tight font-serif">Jadilah Bagian dari Pelestarian Budaya</h2>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">Daftarkan karya Anda, bagikan pengetahuan, atau dukung para seniman. Bersama, kita jaga warisan seni dan budaya Indonesia untuk generasi mendatang.</p>
            <a href="#" class="mt-8 inline-block rounded-lg bg-red-600 px-10 py-4 text-lg font-bold text-white shadow-lg shadow-red-500/40 transition-transform duration-300 hover:bg-red-700 hover:scale-105">
                Bergabung Sekarang
            </a>
        </div>
    </section>
    
    <footer class="bg-gray-800 text-gray-400 py-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Direktori Kesenian. Semua Hak Cipta Dilindungi.</p>
            <p class="text-sm mt-2">Sebuah Proyek untuk Melestarikan Budaya Indonesia.</p>
        </div>
    </footer>

</body>
</html>