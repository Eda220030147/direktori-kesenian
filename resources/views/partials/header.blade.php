<header class="bg-white/70 backdrop-blur-md shadow-md sticky top-0 z-50">
    <nav class="container mx-auto px-6 py-4 flex items-center justify-between">
        <!-- Logo / Brand -->
        <a href="{{ url('/') }}" class="flex items-center space-x-3 group">
            <span class="text-2xl font-extrabold font-serif text-gray-800 group-hover:scale-105 transition-transform">
                Direktori <span class="bg-gradient-to-r from-red-600 to-pink-500 bg-clip-text text-transparent">Kesenian</span>
            </span>
        </a>

        <!-- Menu -->
        <div class="hidden md:flex items-center space-x-8 text-sm font-semibold text-gray-700">
            <a href="{{ url('/') }}" 
               class="relative text-red-600 after:block after:h-0.5 after:bg-red-600 after:scale-x-100 after:transition-transform after:duration-300">
                Beranda
            </a>
            <a href="#galeri" 
               class="relative hover:text-red-600 after:block after:h-0.5 after:bg-red-600 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300">
                Galeri
            </a>
            <a href="#tentang" 
               class="relative hover:text-red-600 after:block after:h-0.5 after:bg-red-600 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300">
                Tentang Kami
            </a>
            <!-- Tombol Masuk -->
            <a href="{{ url('/login') }}" 
               class="ml-4 px-5 py-2 rounded-lg bg-gradient-to-r from-red-500 to-pink-500 text-white shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300">
                Masuk
            </a>
        </div>
    </nav>
</header>
