@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-purple-600 to-indigo-600 text-white">
        <div class="container mx-auto px-6 py-20 flex flex-col lg:flex-row items-center gap-10">
            <!-- Gambar Kiri -->
            <div class="lg:w-1/2">
                <img src="https://upload.wikimedia.org/wikipedia/commons/7/7e/Barong_Bali.jpg" 
                     alt="Kesenian Barong" 
                     class="rounded-2xl shadow-lg w-full object-cover">
            </div>

            <!-- Teks Kanan -->
            <div class="lg:w-1/2">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Kesenian Barong</h1>
                <p class="text-lg leading-relaxed text-gray-100">
                    Barong adalah tarian tradisional Bali yang menggambarkan pertarungan abadi antara kebaikan (Barong) 
                    dan kejahatan (Rangda). Pertunjukan ini sarat dengan makna filosofis, simbol spiritual, 
                    serta menjadi salah satu atraksi budaya yang paling terkenal di Bali.
                </p>
                <a href="#sejarah" 
                   class="inline-block mt-6 bg-white text-indigo-600 px-6 py-3 rounded-lg shadow hover:bg-gray-200 transition">
                    Lihat Detail Sejarah
                </a>
            </div>
        </div>
    </section>

    <!-- Sejarah Section -->
    <section id="sejarah" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold mb-4">Sejarah</h2>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Tarian Barong sudah ada sejak zaman Bali kuno. Konon, tarian ini terinspirasi dari mitologi Bali yang 
                    menceritakan pertarungan antara Barong sebagai lambang kebaikan dan Rangda sebagai lambang keburukan.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Barong juga dipercaya sebagai roh pelindung desa, yang selalu hadir dalam setiap ritual adat 
                    untuk menolak bala serta menjaga keseimbangan spiritual masyarakat Bali.
                </p>
            </div>
            <div>
                <img src="https://www.baligetaway.co.id/wp-content/uploads/2019/03/tari-barong.jpg" 
                     alt="Sejarah Barong" 
                     class="rounded-xl shadow-md">
            </div>
        </div>
    </section>

    <!-- Makna Filosofis -->
    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-bold">Makna Filosofis</h2>
                <p class="text-gray-600 mt-4">
                    Tarian Barong bukan hanya sekadar hiburan, melainkan juga mengandung nilai spiritual yang 
                    mendalam, mencerminkan filosofi hidup masyarakat Bali.
                </p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-xl transition">
                    <h3 class="font-semibold text-xl mb-2">Kebaikan vs Kejahatan</h3>
                    <p class="text-gray-600 text-sm">
                        Pertarungan Barong melawan Rangda melambangkan konflik abadi antara dharma (kebaikan) 
                        dan adharma (kejahatan).
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-xl transition">
                    <h3 class="font-semibold text-xl mb-2">Keselarasan</h3>
                    <p class="text-gray-600 text-sm">
                        Menunjukkan pentingnya keseimbangan hidup antara unsur positif dan negatif di alam semesta.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-xl transition">
                    <h3 class="font-semibold text-xl mb-2">Spiritual</h3>
                    <p class="text-gray-600 text-sm">
                        Barong dianggap sebagai pelindung masyarakat dari pengaruh buruk roh jahat.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Galeri -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold">Galeri Pertunjukan</h2>
                <p class="text-gray-600 mt-4">
                    Beberapa dokumentasi pertunjukan Barong di Bali.
                </p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <img src="https://cdn.idntimes.com/content-images/community/2019/09/barong2-d1d3a7e2e148f8d5d6c29db6a1b43df7.jpg" 
                     class="rounded-lg shadow-lg hover:scale-105 transition" alt="Galeri 1">
                <img src="https://asset.kompas.com/crops/jkXBP3tniD0i5IZxQJGWpHo9I1I=/0x0:1000x667/750x500/data/photo/2022/06/01/6296de6d7c222.jpg" 
                     class="rounded-lg shadow-lg hover:scale-105 transition" alt="Galeri 2">
                <img src="https://www.nativeindonesia.com/wp-content/uploads/2022/06/Tari-Barong.jpg" 
                     class="rounded-lg shadow-lg hover:scale-105 transition" alt="Galeri 3">
            </div>
        </div>
    </section>

    <!-- Lokasi Pertunjukan -->
    <section class="py-20">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-4">Lokasi Pertunjukan Populer</h2>
            <p class="text-gray-600 mb-10">Beberapa tempat di Bali yang sering mengadakan pertunjukan Barong.</p>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-6 bg-white shadow rounded-lg">
                    <h3 class="font-semibold text-lg">Batubulan</h3>
                    <p class="text-sm text-gray-600 mt-2">Pertunjukan paling populer, diadakan hampir setiap hari.</p>
                </div>
                <div class="p-6 bg-white shadow rounded-lg">
                    <h3 class="font-semibold text-lg">Ubud</h3>
                    <p class="text-sm text-gray-600 mt-2">Tampilkan Barong diiringi gamelan khas Bali.</p>
                </div>
                <div class="p-6 bg-white shadow rounded-lg">
                    <h3 class="font-semibold text-lg">Gianyar</h3>
                    <p class="text-sm text-gray-600 mt-2">Dikenal dengan tari Barong tradisional yang lebih sakral.</p>
                </div>
            </div>
        </div>
    </section>

@endsection
