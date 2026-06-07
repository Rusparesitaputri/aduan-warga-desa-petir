<x-app-layout>
    <div class="max-w-md mx-auto p-4 pb-32">

        <h1 class="text-2xl font-bold mb-6 text-gray-800">
            Pengaturan Akun
        </h1>

        {{-- NOTIFIKASI --}}
        @if (session('status'))
            <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('profile.update') }}"
              enctype="multipart/form-data"
              class="space-y-5 bg-white p-5 rounded-2xl shadow">

            @csrf

            {{-- AVATAR --}}
            <div class="text-center">

                <div class="mb-3">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                             class="w-24 h-24 rounded-full object-cover mx-auto border">
                    @else
                        <div class="w-24 h-24 rounded-full bg-gray-200 mx-auto flex items-center justify-center text-gray-500">
                            Foto
                        </div>
                    @endif
                </div>

                <input type="file"
                       name="avatar"
                       class="text-sm w-full border rounded-lg p-2">
            </div>

            {{-- NAMA --}}
            <div>
                <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>

                <input type="text"
                       name="name"
                       value="{{ old('name', auth()->user()->name) }}"
                       class="w-full border rounded-xl p-3 focus:ring focus:ring-lime-200"
                       required>

                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div>
                <label class="block text-sm font-semibold mb-2">Email</label>

                <input type="email"
                       name="email"
                       value="{{ old('email', auth()->user()->email) }}"
                       class="w-full border rounded-xl p-3 focus:ring focus:ring-lime-200"
                       required>

                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ALAMAT --}}
            <div>
                <label class="block text-sm font-semibold mb-2">Alamat</label>

                <textarea name="address"
                          rows="3"
                          class="w-full border rounded-xl p-3 focus:ring focus:ring-lime-200"
                          placeholder="Masukkan alamat lengkap">{{ old('address', auth()->user()->address) }}</textarea>

                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- BUTTON --}}
            <button type="submit"
                    class="w-full bg-lime-500 hover:bg-lime-600 text-white font-bold py-3 rounded-xl transition">
                Simpan Perubahan
            </button>

        </form>
    </div>
</x-app-layout>