<!DOCTYPE html>
<html lang="id">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Petir Bogor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        body { background-color: #1a1a1a; margin: 0; }
        .mobile-wrapper {
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
            background: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* PERBAIKAN UTAMA: Container ini kita buat tembus klik */
        .fixed-bottom-container {
            position: fixed;
            bottom: 0;
            width: 100%;
            max-width: 450px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999; 
            pointer-events: none !important; /* 🔥 Area kosong jadi tembus klik */
        }

    
    .fixed-bottom-container {
        /* ... kode lainnya ... */
        pointer-events: none !important; /* Ini wajib ada agar klik bisa tembus ke belakang */
    }
    .fixed-bottom-container > * {
        pointer-events: auto !important; /* Ini agar tombol navigasi tetap bisa diklik */
    }


        main {
            position: relative;
            z-index: 10;
            padding-bottom: 120px;
        }
    </style>
</head>
<body>
    <div class="mobile-wrapper">
        <main class="flex-1" style="position: relative; z-index: 10; pointer-events: auto !important;">
    {{ $slot }}
</main>

        <div class="fixed-bottom-container">
            @include('layouts.navigation-bottom')
        </div>
    </div>
</body>
</html>