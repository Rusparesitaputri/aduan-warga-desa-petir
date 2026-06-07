<x-app-layout>

    <div class="p-6">

        <h1 class="text-xl font-black text-gray-800 uppercase tracking-widest mb-6">
            Pemberitahuan
        </h1>

        <div class="space-y-4">

            @forelse($notifications as $index => $notif)

                <div
                    x-data="{ open: false }"
                    class="rounded-2xl border overflow-hidden

                    {{ $notif->is_read
                        ? 'bg-white border-gray-100'
                        : 'bg-lime-50 border-lime-200'
                    }}"
                >

                    <!-- HEADER NOTIF -->
                    <button
                        @click="open = !open"
                        class="w-full text-left p-4 flex items-center justify-between hover:bg-gray-50 transition"
                    >

                        <div>

                            <h3 class="text-sm font-bold text-gray-800">
                                {{ $notif->title }}
                            </h3>

                            <p class="text-[10px] text-gray-400 uppercase mt-1">
                                {{ $notif->created_at->diffForHumans() }}
                            </p>

                        </div>

                        <svg
                            :class="open ? 'rotate-180' : ''"
                            class="w-4 h-4 text-gray-400 transition-transform"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M19 9l-7 7-7-7" />
                        </svg>

                    </button>

                    <!-- ISI NOTIF -->
                    <div
                        x-show="open"
                        x-transition
                        class="px-4 pb-4"
                    >

                        <div class="border-t border-gray-100 pt-3">

                            <p class="text-xs text-gray-600 leading-relaxed">
                                {{ $notif->message }}
                            </p>

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-10">

                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">
                        Belum ada pemberitahuan
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</x-app-layout>