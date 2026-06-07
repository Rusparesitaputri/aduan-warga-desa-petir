<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-20">
        <div class="bg-white px-6 py-4 flex items-center gap-4 border-b sticky top-0 z-50">
            <a href="{{ url()->previous() }}" class="text-gray-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-sm font-bold text-gray-800">Detail Laporan #{{ $report->id }}</h1>
        </div>

        <div class="p-4 max-w-xl mx-auto space-y-4">
            <div class="bg-white rounded-[32px] overflow-hidden shadow-sm">
                <img src="{{ asset('storage/'.$report->image) }}" class="w-full h-64 object-cover">
            </div>

            <div class="px-2">
                <h2 class="text-xl font-bold text-gray-900 leading-tight">
                    {{ Str::limit($report->description, 50) }}
                </h2>
            </div>

            <div class="bg-white rounded-[32px] p-6 shadow-sm border border-gray-100">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6">Detail Informasi</h3>
                      
                <div class="space-y-4">
                    <div class="flex">
                        <span class="text-sm text-gray-400 w-24 flex-shrink-0">Kode</span>
                        <span class="text-sm text-gray-400 mr-2">:</span>
                        <span class="text-sm font-bold text-blue-600 break-all uppercase">PETIR-{{ $report->id }}{{ date('His') }}</span>
                    </div>

                    <div class="flex border-t border-gray-50 pt-4">
                        <span class="text-sm text-gray-400 w-24 flex-shrink-0">Tanggal</span>
                        <span class="text-sm text-gray-400 mr-2">:</span>
                        <span class="text-sm font-bold text-gray-800">{{ $report->created_at->format('d M Y H:i') }}</span>
                    </div>

                    <div class="flex border-t border-gray-50 pt-4">
                        <span class="text-sm text-gray-400 w-24 flex-shrink-0">Kategori</span>
                        <span class="text-sm text-gray-400 mr-2">:</span>
                        <span class="text-sm font-bold text-gray-800">{{ $report->category->name ?? 'Umum' }}</span>
                    </div>

                    <div class="flex border-t border-gray-50 pt-4">
                        <span class="text-sm text-gray-400 w-24 flex-shrink-0">Lokasi</span>
                        <span class="text-sm text-gray-400 mr-2">:</span>
                        <span class="text-sm font-medium text-gray-600 leading-relaxed italic">{{ $report->address }}</span>
                    </div>

                    <div class="flex border-t border-gray-50 pt-4 items-center">
                        <span class="text-sm text-gray-400 w-24 flex-shrink-0">Status</span>
                        <span class="text-sm text-gray-400 mr-2">:</span>
                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest
                            @if($report->status == 'pending') bg-yellow-100 text-yellow-600
                            @elseif($report->status == 'process') bg-lime-100 text-lime-700
                            @else bg-red-100 text-red-600 @endif">
                            {{ $report->status == 'process' ? 'Terkirim' : $report->status }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-[32px] p-6 shadow-sm border border-gray-100">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-4">Isi Laporan</h3>
                <p class="text-sm text-gray-600 leading-relaxed">
                    {{ $report->description }}
                </p>
            </div>
        </div>
    </div>
</x-app-layout>