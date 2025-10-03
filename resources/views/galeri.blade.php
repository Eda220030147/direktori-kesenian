@extends('layouts.app')

@section('title', 'Galeri Kesenian')

@section('content')
<!-- Galeri: Tema Merah-Putih -->
<section class="bg-gradient-to-b from-white via-red-50 to-white py-12">
    <div class="container mx-auto px-6">
        <!-- Judul & Search -->
        <div class="max-w-6xl mx-auto text-center mb-10">
            <h1 class="text-4xl md:text-5xl font-extrabold font-serif text-gray-900 mb-3">Galeri Kesenian Nusantara</h1>
            <p class="text-gray-600 mb-6">Katalog berisi ringkasan 15 kesenian — klik "Lihat Detail" untuk informasi lengkap.</p>

            <!-- Search bar -->
            <div class="max-w-xl mx-auto">
                <form action="#" method="GET" class="relative">
                    <input type="search" name="q" placeholder="Cari kesenian, kategori, lokasi..."
                           class="w-full rounded-full border border-gray-200 px-5 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-400">
                    <button type="submit" class="absolute right-1 top-1/2 -translate-y-1/2 px-4 py-2 rounded-full bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition">
                        Cari
                    </button>
                </form>
            </div>
        </div>

        <!-- Kategori chips -->
        <div class="max-w-6xl mx-auto mb-8 px-4">
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="#" class="px-4 py-2 rounded-full text-sm bg-red-600 text-white font-medium shadow">Semua</a>
                <a href="#" class="px-4 py-2 rounded-full text-sm bg-red-50 text-red-700 border border-red-100">Seni Tari</a>
                <a href="#" class="px-4 py-2 rounded-full text-sm bg-red-50 text-red-700 border border-red-100">Seni Musik</a>
                <a href="#" class="px-4 py-2 rounded-full text-sm bg-red-50 text-red-700 border border-red-100">Seni Rupa</a>
                <a href="#" class="px-4 py-2 rounded-full text-sm bg-red-50 text-red-700 border border-red-100">Seni Teater</a>
            </div>
        </div>

        <!-- Grid Katalog (15 dummy items) -->
        <div class="max-w-7xl mx-auto grid gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            {{-- Card 1 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1606788075766-6b0f5d7aab3d?auto=format&fit=crop&w=1200&q=80" alt="Barong" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Barong</h3>
                    <p class="text-sm text-gray-600 mb-4">Tarian Bali yang menggambarkan pertarungan antara kebaikan dan kejahatan.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Tari</span>
                        <a href="{{ url('/detail/barong') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 2 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1519861152086-3d90b7a3f6b9?auto=format&fit=crop&w=1200&q=80" alt="Legong" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Legong</h3>
                    <p class="text-sm text-gray-600 mb-4">Tari klasik Bali: gerakan halus dan ekspresi anggun penari.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Tari</span>
                        <a href="{{ url('/detail/legong') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 3 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1524008271628-0a36d6b2b1b0?auto=format&fit=crop&w=1200&q=80" alt="Kecak" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Kecak</h3>
                    <p class="text-sm text-gray-600 mb-4">Paduan suara "cak" ratusan pria; pertunjukan Ramayana yang khas.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Tari</span>
                        <a href="{{ url('/detail/kecak') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 4 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1533134486753-c06c9d2ca6c5?auto=format&fit=crop&w=1200&q=80" alt="Ogoh-Ogoh" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Ogoh-Ogoh</h3>
                    <p class="text-sm text-gray-600 mb-4">Patung raksasa diarak menjelang Nyepi sebagai simbol pembersihan.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Rupa</span>
                        <a href="{{ url('/detail/ogohogoh') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 5 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=1200&q=80" alt="Wayang Kulit" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Wayang Kulit</h3>
                    <p class="text-sm text-gray-600 mb-4">Pertunjukan bayangan dengan dalang dan filosofi mendalam.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Teater</span>
                        <a href="{{ url('/detail/wayangkulit') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 6 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1530549387789-22e4f2be4cf7?auto=format&fit=crop&w=1200&q=80" alt="Gamelan" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Gamelan</h3>
                    <p class="text-sm text-gray-600 mb-4">Ansambel instrumen perkusi tradisional yang kaya tekstur.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Musik</span>
                        <a href="{{ url('/detail/gamelan') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 7 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1529257414779-19620b6f5f0b?auto=format&fit=crop&w=1200&q=80" alt="Reog" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Reog Ponorogo</h3>
                    <p class="text-sm text-gray-600 mb-4">Atraksi topeng besar dan tarian penuh tenaga dari Jawa Timur.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Tari</span>
                        <a href="{{ url('/detail/reog') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 8 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1200&q=80" alt="Saman" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Tari Saman</h3>
                    <p class="text-sm text-gray-600 mb-4">Gerakan serempak dan ritmis dari Aceh, penuh energi dan presisi.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Tari</span>
                        <a href="{{ url('/detail/saman') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 9 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1599834841220-8b8b4ff2b3c1?auto=format&fit=crop&w=1200&q=80" alt="Jaipong" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Jaipong</h3>
                    <p class="text-sm text-gray-600 mb-4">Tari enerjik khas Jawa Barat dengan ritme gendang yang hidup.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Tari</span>
                        <a href="{{ url('/detail/jaipong') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 10 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1533089860892-a7f20a5d7faf?auto=format&fit=crop&w=1200&q=80" alt="Angklung" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Angklung</h3>
                    <p class="text-sm text-gray-600 mb-4">Instrumen bambu Sunda yang dimainkan bersama untuk harmoni indah.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Musik</span>
                        <a href="{{ url('/detail/angklung') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 11 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1541976076758-2b6c7c6b3b3d?auto=format&fit=crop&w=1200&q=80" alt="Debus" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Debus</h3>
                    <p class="text-sm text-gray-600 mb-4">Atraksi kekebalan tubuh dari Banten yang memukau penonton.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Atraksi</span>
                        <a href="{{ url('/detail/debus') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 12 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1520975917833-5d9f4f2b2a4c?auto=format&fit=crop&w=1200&q=80" alt="Serimpi" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Serimpi</h3>
                    <p class="text-sm text-gray-600 mb-4">Tari keraton Jawa yang anggun dan penuh tata busana tradisi.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Tari</span>
                        <a href="{{ url('/detail/serimpi') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 13 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=80" alt="Tari Api" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Tari Api</h3>
                    <p class="text-sm text-gray-600 mb-4">Tarian dengan atraksi api, sering tampil di upacara dan festival.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Atraksi</span>
                        <a href="{{ url('/detail/tariapi') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 14 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1200&q=80" alt="Tifa" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Tifa</h3>
                    <p class="text-sm text-gray-600 mb-4">Drum tradisional dari Maluku dan Papua dengan ritme khas.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Musik</span>
                        <a href="{{ url('/detail/tifa') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>

            {{-- Card 15 --}}
            <article class="group bg-white rounded-2xl shadow-lg overflow-hidden border hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1516455590571-18256e5bb9ff?auto=format&fit=crop&w=1200&q=80" alt="Kolintang" class="w-full h-52 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-1">Kolintang</h3>
                    <p class="text-sm text-gray-600 mb-4">Instrumen kayu Minahasa dengan melodi lembut dan koordinasi tinggi.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full border border-red-100">Seni Musik</span>
                        <a href="{{ url('/detail/kolintang') }}" class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </article>
        </div>

        <!-- Load more / navigasi -->
        <div class="max-w-7xl mx-auto text-center mt-12">
            <a href="#" class="inline-block px-6 py-3 bg-white text-red-600 border border-red-200 rounded-lg shadow hover:bg-red-50 transition">Muat Lebih Banyak</a>
        </div>
    </div>
</section>
@endsection
