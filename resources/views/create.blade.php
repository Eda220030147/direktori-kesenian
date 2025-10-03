@extends('layouts.app-nofooter')

@section('title', 'Tambah Kesenian - Direktori Kesenian')

@section('content')
<div class="relative min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">

    {{-- Background Gambar + Overlay --}}
    <div class="absolute inset-0">
        <img src="https://cdn.antaranews.com/cache/1200x800/2021/06/07/Bapang-Barong-4.jpeg" 
             alt="Background Kesenian"
             class="w-full h-full object-cover">
        {{-- Gradasi merah ke putih --}}
        <div class="absolute inset-0 bg-gradient-to-b from-red-600/70 via-red-400/40 to-white/90"></div>
    </div>

    {{-- Card Form dengan efek transparan --}}
    <div class="relative z-10 w-full max-w-7xl bg-white/40 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/30 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            
            {{-- Gambar samping --}}
            <div class="hidden lg:block relative">
                <img src="https://cdn.antaranews.com/cache/1200x800/2021/06/07/Bapang-Barong-4.jpeg" 
                     alt="Ilustrasi Seni"
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-b from-red-600/70 via-red-400/40 to-white/60"></div>
                <div class="absolute inset-0 flex items-center justify-center px-6">
                    <div class="text-center text-white drop-shadow-md">
                        <h3 class="text-3xl font-bold font-serif">Kreatif & Budaya</h3>
                        <p class="mt-4 text-sm leading-relaxed max-w-xs mx-auto">Masukkan data kesenian Anda dengan mudah & aman.</p>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="p-10 sm:p-12 bg-white/60 backdrop-blur-md">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 font-serif mb-6">
                    Tambah Data Kesenian
                </h2>

                <form action="POST" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    {{-- Nama Kesenian --}}
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700">Nama Kesenian</label>
                        <input id="nama" name="nama" type="text" required
                               class="mt-1 block w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm placeholder-gray-400 bg-white/70 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                               placeholder="Contoh: Tari Barong">
                    </div>

                    {{-- Jenis --}}
                    <div>
                        <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis Kesenian</label>
                        <select id="jenis" name="jenis" required
                                class="mt-1 block w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm bg-white/70 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                            <option value="" disabled selected>Pilih jenis</option>
                            <option value="Tari">Tari</option>
                            <option value="Musik">Musik</option>
                            <option value="Teater">Teater</option>
                            <option value="Ritual">Ritual</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    {{-- Asal Daerah --}}
                    <div>
                        <label for="asal" class="block text-sm font-medium text-gray-700">Asal Daerah</label>
                        <input id="asal" name="asal" type="text" required
                               class="mt-1 block w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm placeholder-gray-400 bg-white/70 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                               placeholder="Kabupaten / Kota / Provinsi">
                    </div>

                    {{-- Tahun --}}
                    <div>
                        <label for="tahun" class="block text-sm font-medium text-gray-700">Tahun Asal</label>
                        <input id="tahun" name="tahun" type="number" min="0"
                               class="mt-1 block w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm placeholder-gray-400 bg-white/70 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                               placeholder="Misal: 1950">
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" required
                                  class="mt-1 block w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm placeholder-gray-400 bg-white/70 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                                  placeholder="Tuliskan deskripsi lengkap kesenian ini..."></textarea>
                    </div>

                    {{-- Upload Gambar --}}
                    <div>
                        <label for="gambar" class="block text-sm font-medium text-gray-700">Gambar Kesenian</label>
                        <input id="gambar" name="gambar" type="file" accept="image/*"
                               class="mt-1 block w-full text-sm text-gray-500 
                                      file:mr-4 file:py-2 file:px-4 
                                      file:rounded-lg file:border-0 
                                      file:text-sm file:font-semibold 
                                      file:bg-red-600 file:text-white 
                                      hover:file:bg-red-700 transition">
                    </div>

                    {{-- Tombol Kirim --}}
                    <div>
                        <button type="submit"
                                class="w-full inline-flex justify-center py-3 px-6 border border-transparent text-base font-semibold rounded-xl shadow-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transform hover:scale-[1.01] transition">
                            Simpan Kesenian
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
