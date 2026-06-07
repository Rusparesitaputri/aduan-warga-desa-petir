<div class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md bg-white border-t border-gray-100 shadow-[0_-4px_10px_rgba(0,0,0,0.03)] z-40">

    <div class="flex justify-between items-center h-16 px-4 relative">

        {{-- BERANDA --}}
        <a href="{{ route('dashboard') }}"
           class="flex flex-col items-center w-16 {{ request()->routeIs('dashboard') ? 'text-green-600' : 'text-gray-400' }}">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
            <span class="text-[9px] tracking-wider mt-1 font-bold uppercase">
                Beranda
            </span>
        </a>

        {{-- LAPORAN --}}
        <a href="{{ route('reports.me') }}"
           class="flex flex-col items-center w-16 text-gray-400">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <span class="text-[9px] tracking-wider mt-1 font-bold uppercase">
                Laporan
            </span>
        </a>

        {{-- TOMBOL TENGAH --}}
        <div class="w-16 h-16 flex items-center justify-center relative -top-5">
            <div class="absolute w-20 h-20 bg-white rounded-full border-t border-gray-100 shadow-[0_-4px_6px_rgba(0,0,0,0.02)]"></div>
        </div>

        {{-- NOTIF --}}
        <a href="{{ route('notifications') }}"
           class="flex flex-col items-center w-16 text-gray-400">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1"/>
            </svg>
            <span class="text-[9px] tracking-wider mt-1 font-bold uppercase">
                Notif
            </span>
        </a>

        {{-- PROFIL --}}
        <a href="{{ route('profile.edit') }}"
           class="flex flex-col items-center w-16 {{ request()->routeIs('profile.edit') ? 'text-green-600' : 'text-gray-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span class="text-[9px] tracking-wider mt-1 font-bold uppercase">
                Profil
            </span>
        </a>

    </div>
</div>

<div class="fixed bottom-4 left-1/2 -translate-x-1/2 z-50">
    <a href="{{ route('reports.create') }}"
       class="w-14 h-14 rounded-full bg-[#9CCC65] hover:bg-lime-500 shadow-lg flex items-center justify-center transition-transform active:scale-95">
        <svg class="w-8 h-8 text-white"
             fill="none"
             stroke="currentColor"
             viewBox="0 0 24 24">
            <path stroke-width="3" stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
    </a>
</div>