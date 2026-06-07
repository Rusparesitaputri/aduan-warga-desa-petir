<x-app-layout>

<div class="max-w-md mx-auto p-4 pb-32">

    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        Ganti Password
    </h1>

    {{-- NOTIF --}}
    @if (session('status'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}"
          class="space-y-5 bg-white p-5 rounded-2xl shadow">

        @csrf

        {{-- PASSWORD LAMA --}}
        <div>
            <label class="block text-sm font-semibold mb-2">Password Lama</label>

            <div class="relative">
                <input type="password" name="current_password" id="current_password"
                       class="w-full border rounded-xl p-3 pr-10"
                       required>

                <button type="button" onclick="togglePassword('current_password', this)"
                        class="absolute right-3 top-3 text-gray-500">
                    👁
                </button>
            </div>

            @error('current_password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- PASSWORD BARU --}}
        <div>
            <label class="block text-sm font-semibold mb-2">Password Baru</label>

            <div class="relative">
                <input type="password" name="password" id="password"
                       onkeyup="checkStrength(this.value)"
                       class="w-full border rounded-xl p-3 pr-10"
                       required>

                <button type="button" onclick="togglePassword('password', this)"
                        class="absolute right-3 top-3 text-gray-500">
                    👁
                </button>
            </div>

            {{-- STRENGTH BAR --}}
            <div class="mt-2 h-2 bg-gray-200 rounded">
                <div id="strength-bar" class="h-2 rounded transition-all"></div>
            </div>

            <p id="strength-text" class="text-xs mt-1 text-gray-500"></p>

            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- KONFIRMASI --}}
        <div>
            <label class="block text-sm font-semibold mb-2">Konfirmasi Password</label>

            <div class="relative">
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="w-full border rounded-xl p-3 pr-10"
                       required>

                <button type="button" onclick="togglePassword('password_confirmation', this)"
                        class="absolute right-3 top-3 text-gray-500">
                    👁
                </button>
            </div>
        </div>

        {{-- BUTTON --}}
        <button type="submit"
                class="w-full bg-lime-500 hover:bg-lime-600 text-white font-bold py-3 rounded-xl transition">
            Simpan Password
        </button>

    </form>
</div>

{{-- SCRIPT --}}
<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);

    if (input.type === "password") {
        input.type = "text";
        btn.innerHTML = "🙈";
    } else {
        input.type = "password";
        btn.innerHTML = "👁";
    }
}

// PASSWORD STRENGTH
function checkStrength(password) {
    let bar = document.getElementById('strength-bar');
    let text = document.getElementById('strength-text');

    let strength = 0;

    if (password.length >= 6) strength++;
    if (password.match(/[A-Z]/)) strength++;
    if (password.match(/[0-9]/)) strength++;
    if (password.match(/[^A-Za-z0-9]/)) strength++;

    if (strength <= 1) {
        bar.style.width = "25%";
        bar.style.background = "red";
        text.innerHTML = "Lemah";
        text.style.color = "red";
    } else if (strength == 2) {
        bar.style.width = "50%";
        bar.style.background = "orange";
        text.innerHTML = "Sedang";
        text.style.color = "orange";
    } else if (strength == 3) {
        bar.style.width = "75%";
        bar.style.background = "blue";
        text.innerHTML = "Kuat";
        text.style.color = "blue";
    } else {
        bar.style.width = "100%";
        bar.style.background = "green";
        text.innerHTML = "Sangat Kuat";
        text.style.color = "green";
    }
}
</script>

</x-app-layout>