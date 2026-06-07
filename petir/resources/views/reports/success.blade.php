<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Berhasil Dibuat</title>
    {{-- Hubungkan ke CSS/Vite kamu --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 flex items-center justify-center min-h-screen p-6">
    
    <div class="w-full max-w-sm bg-white p-12 rounded-[40px] shadow-2xl shadow-gray-100 flex flex-col items-center text-center">
        
        <div class="mb-10 p-5 rounded-full bg-lime-50">
            <svg class="w-20 h-20 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tight leading-tight mb-4">
            Yessy! Laporan kamu berhasil dibuat
        </h1>

        <p class="text-sm font-medium text-gray-600 leading-relaxed mb-12">
            Kamu bisa melihat laporan yang dibuat di halaman laporan
        </p>

        <a href="{{ route('reports.me') }}" 
           class="inline-block w-full bg-lime-600 hover:bg-lime-700 text-lime-950 font-black text-[11px] uppercase tracking-widest px-8 py-4 rounded-2xl transition-all shadow-lg shadow-lime-100 active:scale-95">
            Lihat Laporan
        </a>

    </div>

</body>
</html>