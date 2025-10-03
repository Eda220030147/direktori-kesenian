@extends('layouts.app-nofooter')

@section('title', 'Login - Direktori Kesenian')

@section('content')
<div class="relative min-h-screen flex items-center justify-center bg-gray-100">
    
    {{-- Background full --}}
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1541562232579-512a21360020?ixlib=rb-4.0.3&q=85&fm=jpg&crop=entropy&cs=srgb&w=1920" 
             class="w-full h-full object-cover opacity-40" alt="Penari Bali">
        <div class="absolute inset-0 bg-gradient-to-br from-red-700/80 to-black/70"></div>
    </div>

    {{-- Card Login --}}
    <div class="relative z-10 w-full max-w-4xl bg-white/90 backdrop-blur-xl rounded-2xl shadow-2xl overflow-hidden flex flex-col lg:flex-row">
        
        {{-- Bagian kiri: Form --}}
        <div class="w-full lg:w-1/2 p-10">
            <h2 class="text-3xl font-bold font-serif text-gray-900">Login</h2>
            <p class="mt-2 text-gray-600">Selamat datang kembali! Silakan masuk ke akun Anda.</p>

            <form class="mt-8 space-y-6">
                {{-- Input Username --}}
                <div>
                    <label for="username" class="sr-only">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input id="username" name="username" type="text" required 
                               class="w-full pl-10 pr-3 py-3 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                               placeholder="Username">
                    </div>
                </div>

                {{-- Input Password --}}
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                              <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input id="password" name="password" type="password" required 
                               class="w-full pl-10 pr-3 py-3 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                               placeholder="Password">
                    </div>
                </div>

                {{-- Tombol Login --}}
                <div>
                    <button type="submit" 
                            class="w-full py-3 px-4 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow-md transition-transform transform hover:scale-[1.02]">
                        Login Sekarang
                    </button>
                </div>
            </form>

            

          
        </div>

        {{-- Bagian Kanan: Welcome --}}
        <div class="hidden lg:block lg:w-1/2 relative">
                <div class="absolute inset-0 bg-gradient-to-br from-red-500 to-red-800"></div>
                <img src="https://images.unsplash.com/photo-1541562232579-512a21360020?ixlib=rb-4.0.3&q=85&fm=jpg&crop=entropy&cs=srgb&w=800" 
                     class="absolute inset-0 w-full h-full object-cover opacity-30" alt="Penari Bali">
                <div class="absolute inset-0 flex items-center justify-center p-12">
                    <div class="bg-white/20 backdrop-blur-lg rounded-2xl p-8 text-white text-center">
                        <h3 class="text-3xl font-bold font-serif">Selamat Datang</h3>
                        <p class="mt-4">Masuk untuk mengakses dan berkontribusi pada data kekayaan budaya Nusantara.</p>
                    </div>
                </div>
            </div>

    </div>
</div>
@endsection
