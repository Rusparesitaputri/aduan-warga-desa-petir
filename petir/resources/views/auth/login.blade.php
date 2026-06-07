<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-white px-6 py-10">

        <!-- HEADER -->
        <div class="w-full max-w-sm mb-6">

            <h1 class="text-xl font-bold text-gray-900 leading-tight">
                Selamat datang Warga Petir 👋
            </h1>

            <p class="text-gray-500 text-xs mt-1">
                Silakan masuk untuk mulai melaporkan kendala.
            </p>

        </div>

        <!-- CARD -->
        <div class="w-full max-w-sm space-y-6">

            <!-- SUCCESS MESSAGE -->
            @if (session('status'))

                <div x-data="{ show: true }"
                     x-show="show"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 transform -translate-y-2"
                     class="flex items-center justify-between p-4 bg-emerald-50 border border-emerald-100 rounded-2xl shadow-sm">

                    <div class="flex items-center gap-3">

                        <div class="w-8 h-8 bg-emerald-500 rounded-xl flex items-center justify-center text-white shadow-sm flex-shrink-0">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="3"
                                      d="M5 13l4 4L19 7">
                                </path>

                            </svg>

                        </div>

                        <div>

                            <p class="text-xs font-bold text-emerald-900">
                                Berhasil!
                            </p>

                            <p class="text-[11px] text-emerald-700 leading-tight">
                                {{ session('status') }}
                            </p>

                        </div>

                    </div>

                    <button @click="show = false"
                            class="text-emerald-400 hover:text-emerald-600 transition-colors p-1">

                        <svg class="w-4 h-4"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12">
                            </path>

                        </svg>

                    </button>

                </div>

            @endif

            <!-- LOGIN GOOGLE -->
            <a href="{{ route('google.login') }}"
               class="group w-full flex items-center justify-center gap-3 py-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-bold shadow-xl shadow-emerald-100 active:scale-[0.98] transition-all duration-200">

                <div class="bg-white p-1 rounded-full group-hover:scale-110 transition-transform">

                    <svg class="w-5 h-5" viewBox="0 0 24 24">

                        <path fill="#EA4335"
                              d="M12.48 10.92v3.28h7.84c-.24 1.84-1.92 5.48-7.84 5.48-5.08 0-9.24-4.2-9.24-9.4s4.16-9.4 9.24-9.4c2.88 0 4.84 1.2 5.92 2.24l2.56-2.48C19.24 1.48 16.12 0 12.48 0 5.8 0 0 5.36 0 12s5.8 12 12.48 12c7.04 0 11.68-4.96 11.68-11.88 0-.8-.08-1.4-.2-2.12h-11.48z"/>

                    </svg>

                </div>

                <span>Masuk dengan Google</span>

            </a>

            <!-- PEMBATAS -->
            <div class="relative flex items-center justify-center">

                <div class="w-full border-t border-gray-100"></div>

                <span class="absolute bg-white px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                    atau email
                </span>

            </div>

            <!-- FORM LOGIN -->
            <form method="POST"
                  action="{{ route('login.process') }}"
                  class="space-y-5">

                @csrf

                <!-- EMAIL -->
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-2 px-1">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="w-full rounded-2xl border-gray-100 bg-gray-50 py-4 px-5 text-sm focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-600 transition-all placeholder:text-gray-300"
                           placeholder="nama@email.com">

                    <x-input-error :messages="$errors->get('email')" class="mt-2 px-1" />

                </div>

                <!-- PASSWORD -->
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-2 px-1">
                        Password
                    </label>

                    <div class="relative">

                        <input type="password"
                               name="password"
                               id="password"
                               required
                               class="w-full rounded-2xl border-gray-100 bg-gray-50 py-4 pl-5 pr-14 text-sm focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-600 transition-all placeholder:text-gray-300"
                               placeholder="••••••••">

                        <button type="button"
                                onclick="togglePassword()"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-emerald-600 transition">

                            <!-- EYE OPEN -->
                            <svg id="eyeOpen"
                                 xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5
                                      c4.478 0 8.268 2.943 9.542 7
                                      -1.274 4.057-5.064 7-9.542 7
                                      -4.477 0-8.268-2.943-9.542-7z"/>

                            </svg>

                            <!-- EYE CLOSE -->
                            <svg id="eyeClose"
                                 xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5 hidden"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M13.875 18.825A10.05 10.05 0 0112 19
                                      c-4.478 0-8.268-2.943-9.542-7
                                      a9.956 9.956 0 012.293-3.95m3.087-2.727
                                      A9.953 9.953 0 0112 5
                                      c4.478 0 8.268 2.943 9.542 7
                                      a9.97 9.97 0 01-4.132 5.411M15 12
                                      a3 3 0 11-6 0 3 3 0 016 0zm6 6L3 3"/>

                            </svg>

                        </button>

                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-2 px-1" />

                </div>

                <!-- REMEMBER -->
                <div class="flex items-center justify-between px-1">

                    <label class="inline-flex items-center cursor-pointer">

                        <input id="remember_me"
                               type="checkbox"
                               name="remember"
                               class="w-5 h-5 rounded-lg border-gray-200 text-emerald-600 focus:ring-emerald-500/20 transition-all">

                        <span class="ml-3 text-xs font-bold text-gray-500">
                            Ingat Saya
                        </span>

                    </label>

                    @if (Route::has('password.request'))

                        <a href="{{ route('password.request') }}"
                           class="text-xs font-bold text-emerald-600 hover:text-emerald-700">

                            Lupa Password?

                        </a>

                    @endif

                </div>

                <!-- BUTTON LOGIN -->
                <button type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 py-4 rounded-2xl text-white font-bold shadow-xl shadow-emerald-100 active:scale-[0.98] transition-all duration-200">

                    Masuk ke Akun

                </button>

            </form>

            <!-- REGISTER -->
            <p class="text-center text-sm font-medium text-gray-500">

                Belum punya akun?

                <a href="{{ route('register') }}"
                   class="text-emerald-600 font-bold hover:text-emerald-700">

                    Daftar

                </a>

            </p>

        </div>

    </div>

    <!-- SCRIPT SHOW PASSWORD -->
    <script>

        function togglePassword() {

            const password = document.getElementById('password');

            const eyeOpen = document.getElementById('eyeOpen');

            const eyeClose = document.getElementById('eyeClose');

            if (password.type === 'password') {

                password.type = 'text';

                eyeOpen.classList.add('hidden');

                eyeClose.classList.remove('hidden');

            } else {

                password.type = 'password';

                eyeOpen.classList.remove('hidden');

                eyeClose.classList.add('hidden');

            }

        }

    </script>

</x-guest-layout>