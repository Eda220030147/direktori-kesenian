@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-red-700 via-red-500 to-white text-white">
        <div class="max-w-7xl mx-auto px-6 py-20 lg:flex lg:items-center lg:gap-12">
            <div class="lg:w-1/2 space-y-6">
                <h1 class="text-4xl md:text-5xl font-bold leading-tight">Tentang Kami</h1>
                <p class="text-lg md:text-xl text-gray-100">
                    Kami hadir untuk melestarikan kesenian Nusantara dengan sentuhan modern. 
                    Menghubungkan generasi muda dengan warisan budaya yang indah.
                </p>
                <a href="#visi" class="px-6 py-3 bg-white text-red-600 font-semibold rounded-lg shadow-lg hover:bg-gray-100 transition">Pelajari Lebih Lanjut</a>
            </div>
            <div class="lg:w-1/2 mt-10 lg:mt-0">
                <img src="/images/my-background.jpg" 
                     alt="Kesenian Nusantara" 
                     class="rounded-2xl shadow-lg">
            </div>
        </div>
    </section>

    <!-- Sejarah -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <img src="/images/adat.png" 
                     alt="Sejarah" 
                     class="rounded-xl shadow-md">
            </div>
            <div>
                <h2 class="text-3xl font-bold mb-4 text-red-600">Sejarah Singkat</h2>
                <p class="text-gray-600 leading-relaxed">
                    Website ini lahir dari kecintaan kami terhadap kesenian lokal. 
                    Dimulai dari sebuah proyek kecil mahasiswa, kini berkembang menjadi platform 
                    yang memudahkan siapa saja untuk mengenal lebih dekat budaya dan seni Nusantara.
                </p>
            </div>
        </div>
    </section>

    <!-- Visi Misi -->
    <section id="visi" class="py-20 bg-gradient-to-r from-white via-red-50 to-white">
        <div class="max-w-5xl mx-auto px-6 text-center space-y-12">
            <h2 class="text-3xl font-bold text-red-600">Visi & Misi Kami</h2>
            <div class="grid md:grid-cols-2 gap-10">
                <div class="bg-white rounded-xl shadow-lg p-8 hover:-translate-y-2 transition border-t-4 border-red-600">
                    <h3 class="text-xl font-semibold mb-3 text-red-700">Visi</h3>
                    <p class="text-gray-600">
                        Menjadi wadah utama dalam mengenalkan dan melestarikan kesenian Nusantara ke seluruh dunia.
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-8 hover:-translate-y-2 transition border-t-4 border-red-600">
                    <h3 class="text-xl font-semibold mb-3 text-red-700">Misi</h3>
                    <ul class="text-gray-600 space-y-3 text-left">
                        <li>❤️ Menyediakan informasi lengkap mengenai kesenian daerah.</li>
                        <li>❤️ Menghubungkan seniman dengan masyarakat luas.</li>
                        <li>❤️ Mengedukasi generasi muda tentang pentingnya budaya.</li>
                        <li>❤️ Menjadi platform promosi karya seni lokal.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Tim -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-12 text-red-600">Tim Kami</h2>
            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-10">
                <!-- Anggota Tim 1 -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-b-4 border-red-600">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" 
                         alt="Tim 1" 
                         class="w-28 h-28 mx-auto rounded-full shadow-md mb-4">
                    <h3 class="font-semibold text-lg text-gray-800">I Gede Putra</h3>
                    <p class="text-sm text-gray-500">Founder</p>
                </div>
                <!-- Anggota Tim 2 -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-b-4 border-red-600">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" 
                         alt="Tim 2" 
                         class="w-28 h-28 mx-auto rounded-full shadow-md mb-4">
                    <h3 class="font-semibold text-lg text-gray-800">Ni Luh Ayu</h3>
                    <p class="text-sm text-gray-500">Creative Director</p>
                </div>
                <!-- Anggota Tim 3 -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-b-4 border-red-600">
                    <img src="https://randomuser.me/api/portraits/men/76.jpg" 
                         alt="Tim 3" 
                         class="w-28 h-28 mx-auto rounded-full shadow-md mb-4">
                    <h3 class="font-semibold text-lg text-gray-800">Ketut Wirawan</h3>
                    <p class="text-sm text-gray-500">Tech Lead</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Closing -->
    <section class="py-20 bg-gradient-to-r from-red-600 to-red-400 text-white">
        <div class="max-w-4xl mx-auto text-center px-6">
            <h2 class="text-3xl font-bold mb-4">Menghubungkan Budaya dan Generasi</h2>
            <p class="text-gray-100 mb-8">
                Kami percaya bahwa budaya bukan hanya untuk dikenang, tetapi juga untuk hidup dalam keseharian. 
                Mari bersama-sama menjaga dan mengembangkan seni Nusantara.
            </p>
            <a href="{{ url('/galeri') }}" 
               class="px-6 py-3 bg-white text-red-600 font-semibold rounded-lg shadow-lg hover:bg-gray-200 transition">
                Lihat Galeri
            </a>
        </div>
    </section>
@endsection
