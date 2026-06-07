<x-app-layout>

<div class="pb-24 bg-gray-50 min-h-screen">

    <!-- ALERT -->
    <div class="px-6 pt-6">

        @if(session('success'))
            <div class="mb-4 p-4 bg-lime-100 text-lime-800 text-xs font-bold rounded-2xl border border-lime-200">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-50 text-red-600 text-xs font-bold rounded-2xl border border-red-100">
                {{ session('error') }}
            </div>
        @endif

    </div>

    <!-- FILTER -->
    <div class="flex overflow-x-auto gap-2 px-6 pt-4 pb-4">

        @php

            $currentStatus = request('status', 'pending');

            $menus = [
                ['label' => 'Terkirim', 'slug' => 'pending'],
                ['label' => 'Diproses', 'slug' => 'process'],
                ['label' => 'Selesai', 'slug' => 'completed'],
                ['label' => 'Ditolak', 'slug' => 'rejected'],
            ];

        @endphp

        @foreach($menus as $menu)

            <a href="{{ route('reports.me', ['status' => $menu['slug']]) }}"
               class="shrink-0 px-5 py-2.5 rounded-full text-[10px] font-black uppercase tracking-wider transition

               {{ $currentStatus == $menu['slug']
                    ? 'bg-lime-100 text-lime-700 border border-lime-200'
                    : 'bg-white text-gray-400 border border-gray-200 hover:bg-gray-100'
               }}">

                {{ $menu['label'] }}

            </a>

        @endforeach

    </div>

    <!-- CONTENT -->
    <div class="px-6">

        @if($reports->isEmpty())

            <div class="flex flex-col items-center justify-center text-center py-24">

                <h3 class="text-lg font-black text-gray-800">
                    Belum ada laporan
                </h3>

                <p class="text-gray-400 text-xs mt-2">
                    Laporan akan muncul di sini
                </p>

            </div>

        @else

            <!-- GRID -->
            <div class="grid gap-5 pt-4">

                @foreach($reports as $report)

                    @php

                        $status = $report->status;

                        // NORMALISASI STATUS
                        if (in_array($status, ['done', 'finished', 'selesai'])) {
                            $status = 'completed';
                        }

                        if (in_array($status, ['reject', 'ditolak'])) {
                            $status = 'rejected';
                        }

                    @endphp

                    <!-- CARD -->
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">

                        <!-- DETAIL -->
                        <a href="{{ route('reports.show', $report->id) }}"
                           class="flex flex-col h-full">

                            <!-- IMAGE -->
                            @if($report->image)

                                <img src="{{ asset('storage/'.$report->image) }}"
                                     class="w-full h-52 object-cover">

                            @endif

                            <!-- BODY -->
                            <div class="p-5 flex flex-col flex-1">

                                <!-- STATUS -->
                                <div class="flex items-start justify-between mb-3">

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

                                <!-- DESKRIPSI -->
                                <h3 class="text-sm font-black text-gray-800 leading-relaxed line-clamp-2 min-h-[44px]">

                                    {{ $report->description }}

                                </h3>

                                <!-- LOKASI -->
                                <p class="text-[11px] text-gray-500 mt-3 truncate">
                                    📍 {{ $report->address }}
                                </p>

                                <!-- KOMENTAR ADMIN -->
                                <div class="mt-4">

                                    @if($report->comments->count())

                                        <div class="border-t border-gray-100 pt-3">

                                            <p class="text-[10px] font-black uppercase text-gray-400 mb-2 tracking-wider">
                                                Komentar Admin
                                            </p>

                                            <div class="space-y-2">

                                                @foreach($report->comments->take(1) as $comment)

                                                    <div class="bg-blue-50 border border-blue-100 rounded-2xl px-3 py-2 min-h-[70px]">

                                                        <div class="flex items-center justify-between mb-1">

                                                            <span class="text-[10px] font-black uppercase text-blue-700">
                                                                Admin
                                                            </span>

                                                            <span class="text-[9px] text-gray-400">
                                                                {{ $comment->created_at->diffForHumans() }}
                                                            </span>

                                                        </div>

                                                        <p class="text-[11px] text-gray-700 leading-relaxed line-clamp-2">

                                                            {{ $comment->comment }}

                                                        </p>

                                                    </div>

                                                @endforeach

                                            </div>

                                        </div>

                                    @else

                                        <!-- KOSONGKAN RUANG SUPAYA TINGGI SAMA -->
                                        <div class="min-h-[95px]"></div>

                                    @endif

                                </div>

                            </div>

                        </a>

                       <!-- FOOTER -->
<div class="mt-auto flex items-center justify-between px-5 py-4 border-t border-gray-100 bg-gray-50">

    <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">
        ID #{{ $report->id }}
    </span>

    @php

        $status = $report->status;

        // NORMALISASI STATUS
        if (in_array($status, ['done', 'finished', 'selesai'])) {
            $status = 'completed';
        }

        if (in_array($status, ['reject', 'ditolak'])) {
            $status = 'rejected';
        }

    @endphp

    <!-- HANYA STATUS PENDING YANG BISA EDIT -->
    @if($status == 'pending')

        <div class="flex gap-2">

            <!-- EDIT -->
            <a href="{{ route('reports.edit', $report->id) }}"
               class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-wider transition">

                Edit

            </a>

            <!-- DELETE -->
            <form action="{{ route('reports.destroy', $report->id) }}"
                  method="POST"
                  onsubmit="return confirm('Hapus laporan ini?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-wider transition">

                    Hapus

                </button>

            </form>

        </div>

    @else

        <!-- STATUS -->
        <div class="px-3 py-2 rounded-xl bg-gray-100 text-gray-500 text-[10px] font-black uppercase tracking-wider">

            @if($status == 'process')
                Sedang Diproses

            @elseif($status == 'completed')
                Laporan Selesai

            @elseif($status == 'rejected')
                Laporan Ditolak
            @endif

        </div>

    @endif

</div>

                    </div>

                @endforeach

            </div>

        @endif

    </div>

</div>

</x-app-layout>