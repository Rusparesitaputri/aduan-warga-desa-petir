<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto p-6 md:p-10">

    <!-- HEADER -->
    <div class="flex items-center justify-between mb-6">

        <a href="{{ url()->previous() ?: route('dashboard') }}"
   class="text-sm text-blue-600 font-bold hover:text-blue-800 transition">
    ← Kembali
</a>

        <span class="text-xs text-gray-400 font-semibold uppercase">
            ID Laporan #{{ $report->id }}
        </span>

    </div>

    <!-- CARD -->
    <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">

        <!-- FOTO -->
        @if($report->image)
            <img src="{{ asset('storage/'.$report->image) }}"
                 class="w-full h-[420px] object-cover">
        @endif

        <div class="p-8">

            <!-- USER -->
            <div class="flex items-center gap-4 mb-8">

                <div class="w-16 h-16 rounded-full bg-lime-100 flex items-center justify-center text-2xl font-black text-lime-700">
                    {{ strtoupper(substr($report->user->name ?? 'U', 0, 1)) }}
                </div>

                <div>
                    <h1 class="text-xl font-black text-gray-800">
                        {{ $report->user->name ?? 'User' }}
                    </h1>

                    <p class="text-sm text-gray-400">
                        {{ $report->user->email ?? '-' }}
                    </p>
                </div>

            </div>

            <!-- STATUS -->
            <div class="mb-8">

                @php
                    $status = $report->status;

                    if (in_array($status, ['done', 'finished', 'selesai'])) {
                        $status = 'completed';
                    }
                @endphp

                <span class="px-4 py-2 rounded-2xl text-xs font-black uppercase tracking-widest

                    @if($status == 'pending')
                        bg-yellow-100 text-yellow-700

                    @elseif($status == 'process')
                        bg-blue-100 text-blue-700

                    @elseif($status == 'completed')
                        bg-green-100 text-green-700

                    @elseif($status == 'rejected')
                        bg-red-100 text-red-700

                    @else
                        bg-gray-100 text-gray-600
                    @endif
                ">

                    @if($status == 'pending')
                        TERKIRIM

                    @elseif($status == 'process')
                        DIPROSES

                    @elseif($status == 'completed')
                        SELESAI

                    @elseif($status == 'rejected')
                        DITOLAK

                    @else
                        {{ strtoupper($status) }}
                    @endif

                </span>

            </div>

            <!-- GRID -->
            <div class="grid lg:grid-cols-2 gap-6 mb-8">

                <!-- INFORMASI -->
                <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100">

                    <h3 class="text-sm font-black text-gray-800 mb-5 uppercase tracking-wider">
                        Informasi Pengaduan
                    </h3>

                    <div class="space-y-5 text-sm">

                        <div>
                            <p class="text-gray-400 mb-1">
                                Kategori
                            </p>

                            <p class="font-bold text-gray-800">
                                {{ $report->category->name ?? 'Umum' }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-gray-200">
                            <p class="text-gray-400 mb-1">
                                Tanggal
                            </p>

                            <p class="font-bold text-gray-800">
                                {{ $report->created_at->format('d M Y H:i') }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-gray-200">
                            <p class="text-gray-400 mb-2">
                                Lokasi Pengaduan
                            </p>

                            <p class="font-medium text-gray-700 leading-relaxed">
                                📍 {{ $report->address ?? 'Lokasi tidak tersedia' }}
                            </p>
                        </div>

                        @if($report->latitude && $report->longitude)

                        <div class="pt-4 border-t border-gray-200">

                            <div class="grid grid-cols-2 gap-4">

                                <div>
                                    <p class="text-gray-400 mb-1 text-xs uppercase">
                                        Latitude
                                    </p>

                                    <p class="font-bold text-gray-800 text-xs break-all">
                                        {{ $report->latitude }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-gray-400 mb-1 text-xs uppercase">
                                        Longitude
                                    </p>

                                    <p class="font-bold text-gray-800 text-xs break-all">
                                        {{ $report->longitude }}
                                    </p>
                                </div>

                            </div>

                        </div>

                        @endif

                    </div>

                </div>

                <!-- MAP SATELIT -->
                <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100">

                    <h3 class="text-sm font-black text-gray-800 mb-5 uppercase tracking-wider">
                        Lokasi Satelit
                    </h3>

                    @if($report->latitude && $report->longitude)

                        <div class="overflow-hidden rounded-3xl border border-gray-200 shadow-sm">

                            <iframe
                                width="100%"
                                height="350"
                                style="border:0"
                                loading="lazy"
                                allowfullscreen
                                referrerpolicy="no-referrer-when-downgrade"
                                class="rounded-3xl"
                                src="https://maps.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}&hl=id&z=19&t=k&output=embed">
                            </iframe>

                        </div>

                        <!-- BUTTON MAP -->
                        <div class="flex flex-wrap gap-3 mt-5">

                            <a href="https://maps.google.com/?q={{ $report->latitude }},{{ $report->longitude }}"
                               target="_blank"
                               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-2xl text-xs font-black uppercase tracking-wider transition">

                                Buka Google Maps

                            </a>

                            <a href="https://www.google.com/maps/search/?api=1&query={{ $report->latitude }},{{ $report->longitude }}"
                               target="_blank"
                               class="bg-gray-900 hover:bg-black text-white px-5 py-3 rounded-2xl text-xs font-black uppercase tracking-wider transition">

                                Navigasi

                            </a>

                        </div>

                    @else

                        <div class="h-[350px] bg-white rounded-3xl border border-dashed border-gray-300 flex items-center justify-center">

                            <div class="text-center">

                                <p class="font-bold text-gray-500">
                                    Lokasi tidak tersedia
                                </p>

                                <p class="text-xs text-gray-400 mt-2">
                                    User tidak mengirim koordinat GPS
                                </p>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

            <!-- DESKRIPSI -->
            <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100 mb-8">

                <h3 class="font-black text-gray-800 mb-4 uppercase text-sm tracking-wider">
                    Deskripsi Pengaduan
                </h3>

                <p class="text-gray-700 leading-relaxed text-sm">
                    {{ $report->description }}
                </p>

            </div>

            <!-- DOWNLOAD PDF -->
            <div class="mb-8 flex flex-wrap gap-4">

                <a href="{{ route('reports.pdf', $report->id) }}"
                   class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-2xl text-sm font-black uppercase tracking-wider transition">

                    Download PDF

                </a>

            </div>

            <!-- UPDATE STATUS -->
            <div class="bg-white border border-gray-100 rounded-3xl p-6">

                <h3 class="font-black text-gray-800 mb-4 uppercase text-sm tracking-wider">
                    Update Status Laporan
                </h3>

                <form action="{{ route('admin.report.status', $report->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <select name="status"
                            onchange="this.form.submit()"
                            class="w-full md:w-72 border border-gray-200 rounded-2xl px-5 py-3 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-lime-400">

                        <option value="pending"
                            {{ $status == 'pending' ? 'selected' : '' }}>
                            TERKIRIM
                        </option>

                        <option value="process"
                            {{ $status == 'process' ? 'selected' : '' }}>
                            DIPROSES
                        </option>

                        <option value="completed"
                            {{ $status == 'completed' ? 'selected' : '' }}>
                            SELESAI
                        </option>

                        <option value="rejected"
                            {{ $status == 'rejected' ? 'selected' : '' }}>
                            DITOLAK
                        </option>

                    </select>

                </form>

            </div>

                <!-- KOMENTAR -->
<div class="bg-white border border-gray-100 rounded-3xl p-6 mb-8">

    <h3 class="font-black text-gray-800 mb-4 uppercase text-sm tracking-wider">
        Komentar
    </h3>

    <!-- LIST KOMENTAR -->
    <div class="space-y-4 mb-6">
        @forelse($report->comments as $comment)
            <div class="bg-gray-50 p-4 rounded-2xl">
                <p class="text-sm font-bold text-gray-800">
                    {{ $comment->user->name }}
                </p>

                <p class="text-sm text-gray-600 mt-1">
                    {{ $comment->comment }}
                </p>

                <p class="text-xs text-gray-400 mt-2">
                    {{ $comment->created_at->diffForHumans() }}
                </p>
            </div>
        @empty
            <p class="text-sm text-gray-400">Belum ada komentar</p>
        @endforelse
    </div>

    <!-- FORM KOMENTAR -->
<form action="{{ route('report.comment', $report->id) }}" method="POST">
    @csrf

    <textarea name="comment" class="w-full border p-3"></textarea>

    <button type="submit">
        Kirim
    </button>
</form>

</div>

        </div>

    </div>

</div>

</body>
</html>