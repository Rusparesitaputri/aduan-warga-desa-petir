<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Petir - Petir Bogor</title>

    @vite(['resources/css/app.css'])

    <style>
        .bg-lime-main {
            background-color: #a3e635;
            color: #1a2e05;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans">

<!-- HEADER -->
<div class="bg-white shadow-sm px-10 py-5 flex justify-between items-center border-b-2 border-lime-400">

    <h1 class="text-2xl font-black text-gray-800">
        ADMIN <span class="text-lime-600">PETIR</span>
    </h1>

    <form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit"
        class="text-sm font-bold text-red-500 hover:text-red-700 transition">
        LOGOUT →
    </button>
</form>

</div>

<div class="p-10">

    @if(session('success'))
        <div class="mb-6 p-4 bg-lime-100 border-l-4 border-lime-500 text-lime-800 font-bold rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <table class="w-full text-sm text-left">

            <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-black">
                <tr>
                    <th class="p-5">Profil User</th>
                    <th class="p-5">Kategori</th>
                    <th class="p-5">Lokasi</th>
                    <th class="p-5">Foto</th>
                    <th class="p-5">Status</th>
                    <th class="p-5">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($reports as $report)

                @php
                    /**
                     * 🔥 NORMALISASI STATUS WAJIB
                     * supaya data lama tidak kacau
                     */
                    $status = $report->status;

                    if (in_array($status, ['done', 'finished', 'selesai'])) {
                        $status = 'completed';
                    }

                    if (in_array($status, ['tolak', 'reject'])) {
                        $status = 'rejected';
                    }
                @endphp

                <tr class="hover:bg-gray-50 transition">

                   <td class="p-5">

    <div class="flex items-center gap-3">

        <!-- FOTO PROFIL -->
        @if($report->user && $report->user->profile_photo_path)
            <img src="{{ asset('storage/' . $report->user->profile_photo_path) }}"
                 class="w-12 h-12 rounded-full object-cover border">
        @else
            <div class="w-12 h-12 rounded-full bg-lime-100 flex items-center justify-center font-black text-lime-700">
                {{ strtoupper(substr($report->user->name ?? 'U', 0, 1)) }}
            </div>
        @endif

        <!-- DATA USER -->
        <div>
            <h3 class="font-bold text-gray-800">
                {{ $report->user->name ?? 'User' }}
            </h3>

            <p class="text-xs text-gray-400">
                {{ $report->user->email ?? '-' }}
            </p>
        </div>

    </div>

</td>

                    <td class="p-5">
                        {{ $report->category->name ?? 'Umum' }}
                    </td>

                    <!-- LOKASI -->
<td class="p-5">

    <div class="space-y-2">

        <p class="text-xs text-gray-700 font-semibold">
            📍 {{ $report->address ?? 'Lokasi tidak tersedia' }}
        </p>

        @if($report->latitude && $report->longitude)

            <a href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}"
               target="_blank"
               class="inline-block text-[10px] bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-bold hover:bg-blue-200">

                LIHAT MAPS

            </a>

        @endif

    </div>

</td>

                    <td class="p-5">
                        @if($report->image)
                            <img src="{{ asset('storage/' . $report->image) }}"
                                 class="w-16 h-16 object-cover rounded-xl border">
                        @else
                            <span class="text-xs text-gray-400">Tidak ada foto</span>
                        @endif
                    </td>

                    <!-- STATUS -->
                    <td class="p-5">

                        <span class="px-3 py-1 text-[10px] font-bold rounded-full uppercase

                            @if($status == 'process')
                                bg-blue-100 text-blue-700

                            @elseif($status == 'completed')
                                bg-green-100 text-green-700

                            @elseif($status == 'rejected')
                                bg-red-100 text-red-700

                            @else
                                bg-gray-100 text-gray-500
                            @endif
                        ">

                            {{ strtoupper($status) }}

                        </span>

                    </td>

                    <!-- AKSI -->
                    <td class="p-5">

                        <div class="flex flex-col gap-3">
                            <a href="{{ route('admin.report.show', $report->id) }}"
   class="bg-blue-100 text-blue-700 px-4 py-2 rounded-xl text-xs font-bold">

    DETAIL

</a>

                            <form action="{{ route('admin.report.status', $report->id) }}"
                                  method="POST">
                                @csrf
                                @method('PUT')

                                <select name="status"
                                        onchange="this.form.submit()"
                                        class="border rounded-lg px-3 py-2 text-xs font-bold w-full">

                                    <option value="process" {{ $status == 'process' ? 'selected' : '' }}>
                                        PROSES
                                    </option>

                                    <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>
                                        SELESAI
                                    </option>

                                    <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>
                                        TOLAK
                                    </option>

                                </select>

                            </form>

                            <form action="{{ route('admin.report.delete', $report->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus laporan ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="text-xs text-red-500 font-bold hover:text-red-700">
                                    HAPUS
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="6" class="p-10 text-center text-gray-400 font-semibold">
                        Belum ada laporan masuk
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>