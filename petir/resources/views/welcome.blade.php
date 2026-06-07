<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Lapor Pak! - Kabupaten Bogor</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,600,800" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans antialiased text-gray-900">

        <div class="relative min-h-screen flex flex-col items-center justify-center px-8 py-12 overflow-hidden">
            
            <div class="absolute top-0 left-0 w-full h-2 bg-emerald-600"></div>
            <div class="absolute top-2 left-0 w-full h-1 bg-amber-400"></div>
            <div class="absolute top-3 left-0 w-full h-0.5 bg-rose-500"></div>

            <div class="mb-8">
                <div class="w-20 h-20 bg-emerald-600 rounded-[2rem] flex items-center justify-center shadow-2xl shadow-emerald-200 rotate-3">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
            </div>

            <div class="text-center space-y-4 mb-12">
                <h1 class="text-4xl font-black tracking-tighter leading-tight">
                    PETIR <br/>
                    <span class="text-emerald-600">BOGOR</span>
                </h1>
                <p class="text-gray-500 text-sm font-medium leading-relaxed max-w-xs mx-auto">
                    Layanan Pengaduan Masyarakat <br> 
                    <span class="text-amber-600 font-bold">Kabupaten Bogor</span> Online.
                </p>
            </div>

            <div class="w-full max-w-xs space-y-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="block w-full py-4 bg-emerald-600 text-white text-center font-bold rounded-2xl shadow-lg shadow-emerald-100 active:scale-95 transition-all">
                        Masuk ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="block w-full py-4 bg-emerald-600 text-white text-center font-bold rounded-2xl shadow-lg shadow-emerald-100 active:scale-95 transition-all">
                        Log In
                    </a>
                    <a href="{{ route('register') }}" class="block w-full py-4 bg-white text-emerald-600 border-2 border-emerald-50 text-center font-bold rounded-2xl active:scale-95 transition-all">
                        Daftar Akun Warga
                    </a>
                @endif
            </div>

            <div class="mt-16 flex flex-col items-center space-y-4">
                <div class="flex items-center gap-2">
                    <div class="h-1 w-8 bg-emerald-600 rounded-full"></div>
                    <div class="h-1 w-8 bg-amber-400 rounded-full"></div>
                    <div class="h-1 w-8 bg-rose-500 rounded-full"></div>
                </div>
                <p class="text-[10px] font-black text-gray-300 uppercase tracking-[0.2em]">
                    Tegar Beriman &bull; 2026
                </p>
            </div>

            <div class="absolute -bottom-20 -right-20 w-48 h-48 bg-emerald-50 rounded-full blur-3xl opacity-50"></div>
        </div>

    </body>
</html>