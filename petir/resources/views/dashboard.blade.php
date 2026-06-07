<x-app-layout>

<div class="bg-gray-50 min-h-screen pb-28">

    <!-- HEADER -->
    <div class="px-6 pt-10">

        <p class="text-lime-600 text-sm font-black uppercase tracking-widest">
            {{ auth()->user()?->name }} 👋
        </p>

        <h1 class="text-2xl font-black text-gray-900 leading-tight mt-2">
            Pusat Aduan Warga Petir
        </h1>

        <p class="text-xs text-gray-400 mt-2 leading-relaxed">
            Layanan pengaduan masyarakat cepat, transparan, dan mudah diakses warga Desa Petir.
        </p>

    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-3 gap-3 px-6 mt-8">

        <!-- TOTAL -->
        <div class="bg-white rounded-3xl border border-gray-100 p-4 text-center shadow-sm">

            <p class="text-[10px] uppercase font-black text-gray-400 tracking-wider">
                Total
            </p>

            <h2 class="text-3xl font-black text-gray-800 mt-2">
                {{ $allReports->count() }}
            </h2>

        </div>

        <!-- PROSES -->
        <div class="bg-white rounded-3xl border border-gray-100 p-4 text-center shadow-sm">

            <p class="text-[10px] uppercase font-black text-blue-500 tracking-wider">
                Diproses
            </p>

            <h2 class="text-3xl font-black text-blue-600 mt-2">
                {{ $allReports->where('status', 'process')->count() }}
            </h2>

        </div>

        <!-- SELESAI -->
        <div class="bg-white rounded-3xl border border-gray-100 p-4 text-center shadow-sm">

            <p class="text-[10px] uppercase font-black text-green-500 tracking-wider">
                Selesai
            </p>

            <h2 class="text-3xl font-black text-green-600 mt-2">
                {{ $allReports->whereIn('status', ['completed', 'done', 'finished', 'selesai'])->count() }}
            </h2>

        </div>

    </div>

    <!-- INFORMASI -->
    <div class="px-6 mt-8">

        <div class="bg-lime-50 border border-lime-100 rounded-3xl p-5">

            <h4 class="text-xs font-black text-lime-800 uppercase tracking-widest mb-3">
                Informasi Pengaduan
            </h4>

            <p class="text-[11px] text-lime-700 leading-relaxed">
                Gunakan layanan ini untuk melaporkan kendala di lingkungan Desa Petir.
                Pastikan bukti foto dan lokasi GPS jelas agar admin dapat segera menindaklanjuti laporan.
            </p>

        </div>

    </div>

    <!-- TITLE -->
    <div class="px-6 mt-8 mb-4">

        <h2 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em]">
            Aduan Warga Terbaru
        </h2>

    </div>

    <!-- LIST -->
    <div class="px-6 space-y-5">

        @forelse($allReports as $report)

            @php

                $status = $report->status;

                if (in_array($status, ['done', 'finished', 'selesai'])) {
                    $status = 'completed';
                }

                if (in_array($status, ['reject', 'ditolak'])) {
                    $status = 'rejected';
                }

            @endphp

            <a href="{{ route('reports.show', $report->id) }}"
               class="block group">

                <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm transition hover:border-lime-300 active:scale-[0.99]">

                    <!-- IMAGE -->
                    @if($report->image)

                        <img src="{{ asset('storage/'.$report->image) }}"
                             class="w-full h-52 object-cover">

                    @endif

                    <div class="p-5">

                        <!-- STATUS -->
                        <div class="flex items-start justify-between mb-4">

                            <span class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider

                                @if($status == 'pending')
                                    bg-yellow-100 text-yellow-700

                                @elseif($status == 'process')
                                    bg-blue-100 text-blue-700

                                @elseif($status == 'completed')
                                    bg-green-100 text-green-700

                                @elseif($status == 'rejected')
                                    bg-red-100 text-red-700
                                @endif
                            ">

                                @if($status == 'pending')
                                    Terkirim

                                @elseif($status == 'process')
                                    Diproses

                                @elseif($status == 'completed')
                                    Selesai

                                @elseif($status == 'rejected')
                                    Ditolak
                                @endif

                            </span>

                            <span class="text-[10px] text-gray-400 font-bold">
                                {{ $report->created_at->format('d M Y') }}
                            </span>

                        </div>

                        <!-- USER -->
                        <div class="flex items-center gap-2 mb-3">

                            <div class="w-7 h-7 rounded-full bg-gray-100 flex items-center justify-center text-[10px] font-black text-gray-600 uppercase">
                                {{ strtoupper(substr($report->user->name ?? 'U', 0, 1)) }}
                            </div>

                            <p class="text-[11px] font-black text-gray-700 uppercase">
                                {{ $report->user->name ?? 'User' }}
                            </p>

                            <span class="text-gray-300 text-xs">•</span>

                            <p class="text-[10px] text-gray-400 uppercase font-black">
                                {{ $report->category->name ?? 'Umum' }}
                            </p>

                        </div>

                        <!-- TITLE -->
                        <h3 class="text-sm font-black text-gray-900 uppercase leading-relaxed group-hover:text-lime-600 transition">

                            {{ $report->title ?? 'Tanpa Judul' }}

                        </h3>

                        <!-- DESCRIPTION -->
                        <p class="text-[11px] text-gray-500 leading-relaxed mt-2 line-clamp-2">

                            {{ $report->description }}

                        </p>

                        <!-- ADDRESS -->
                        <div class="flex items-start gap-1 mt-4">

                            <span class="text-[10px]">
                                📍
                            </span>

                            <p class="text-[10px] text-gray-400 italic leading-relaxed">

                                {{ \Illuminate\Support\Str::limit($report->address, 70) }}

                            </p>

                        </div>

                        <!-- KOMENTAR ADMIN -->
                        @if($report->comments->count())

                            <div class="mt-4 border-t border-gray-100 pt-4">

                                <p class="text-[10px] uppercase font-black text-gray-400 tracking-wider mb-2">
                                    Komentar Admin
                                </p>

                                <span class="text-[9px] px-2 py-1 bg-gray-100 text-gray-500 rounded-full font-bold uppercase">
    Pelapor Warga
</span>

                                @foreach($report->comments->take(1) as $comment)

                                    <div class="bg-blue-50 border border-blue-100 rounded-2xl px-3 py-2">

                                        <div class="flex items-center justify-between mb-1">

                                            <span class="text-[9px] font-black uppercase text-blue-700">
                                                Admin
                                            </span>

                                            <span class="text-[9px] text-gray-400">
                                                {{ $comment->created_at->diffForHumans() }}
                                            </span>

                                        </div>

                                        <p class="text-[11px] text-gray-700 leading-relaxed">

                                            {{ $comment->comment }}

                                        </p>

                                    </div>

                                @endforeach

                            </div>

                        @endif

                    </div>

                </div>

            </a>

        @empty

            <div class="bg-white border-2 border-dashed border-gray-200 rounded-3xl py-24 text-center">

                <p class="text-xs uppercase tracking-widest font-black text-gray-400">
                    Belum ada pengaduan masyarakat
                </p>

            </div>

        @endforelse

    </div>

</div>

</x-app-layout>