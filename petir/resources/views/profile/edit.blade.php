<x-app-layout>

    <div class="min-h-screen bg-white p-6 pb-80 relative z-0">

        <!-- PROFILE HEADER -->
        <div class="text-center mt-10 mb-10">

            <!-- FOTO PROFIL -->
            <div class="flex justify-center mb-4">

                @if(Auth::user()->avatar)

                    <img
                        src="{{ asset('storage/' . Auth::user()->avatar) }}"
                        alt="Profile"
                        class="w-28 h-28 rounded-full object-cover border-4 border-white shadow-lg"
                    >

                @else

                    <div class="w-28 h-28 rounded-full bg-gray-200 flex items-center justify-center border-4 border-white shadow-lg">

                        <span class="text-gray-400 text-sm font-bold">
                            No Photo
                        </span>

                    </div>

                @endif

            </div>

            <!-- NAMA -->
            <h1 class="text-2xl font-black text-gray-900">
                {{ Auth::user()->name }}
            </h1>

        </div>

        <!-- STATISTIK -->
        <div class="flex justify-between gap-3 mb-10">

            @php

                $activeReports = \App\Models\Report::where('user_id', Auth::id())
                    ->whereIn('status', [
                        'pending',
                        'process'
                    ])
                    ->count();

                $completedReports = \App\Models\Report::where('user_id', Auth::id())
                    ->whereIn('status', [
                        'completed',
                        'done',
                        'finished',
                        'selesai'
                    ])
                    ->count();

            @endphp

            <!-- LAPORAN AKTIF -->
            <a href="{{ route('reports.me', ['status' => 'pending']) }}"
               class="w-1/2 bg-white border rounded-2xl p-5 text-center shadow-sm active:scale-95 transition">

                <p class="text-[10px] text-yellow-400 font-bold uppercase tracking-wider">
                    Laporan Aktif
                </p>

                <p class="text-3xl font-black text-yellow-400 mt-2">
                    {{ $activeReports }}
                </p>

            </a>

            <!-- LAPORAN SELESAI -->
            <a href="{{ route('reports.me', ['status' => 'completed']) }}"
               class="w-1/2 bg-white border rounded-2xl p-5 text-center shadow-sm active:scale-95 transition">

                <p class="text-[10px] text-green-500 font-bold uppercase tracking-wider">
                    Laporan Selesai
                </p>

                <p class="text-3xl font-black text-green-600 mt-2">
                    {{ $completedReports }}
                </p>

            </a>

        </div>

        <!-- MENU -->
        <div class="space-y-3 relative z-[100]">

            <!-- PENGATURAN AKUN -->
            <a href="{{ route('profile.account') }}"
               class="block p-4 border rounded-xl bg-white shadow-sm hover:bg-gray-50 transition">

                Pengaturan Akun

            </a>

            <!-- PASSWORD -->
            <a href="{{ route('profile.password') }}"
               class="block p-4 border rounded-xl bg-white shadow-sm hover:bg-gray-50 transition">

                Kata Sandi

            </a>

            <!-- BANTUAN -->
            <a href="https://wa.me/62895364422061"
               target="_blank"
               class="block p-4 border rounded-xl text-center text-yellow-500 font-bold hover:bg-yellow-50 transition">

                Bantuan

            </a>

        </div>

        <!-- LOGOUT -->
        <form method="POST"
              action="{{ route('logout') }}"
              class="mt-10">

            @csrf

            <button
                type="submit"
                class="w-full border border-red-500 text-red-500 p-4 rounded-full font-bold hover:bg-red-50 transition">

                Keluar

            </button>

        </form>

    </div>

</x-app-layout>