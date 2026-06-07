<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gray-50 px-6 py-12">
        
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-black text-gray-800 tracking-tighter">DESA <span class="text-emerald-600">PETIR</span></h2>
            <p class="text-[10px] text-gray-400 font-bold uppercase mt-1 tracking-widest">Layanan Pengaduan Masyarakat</p>
        </div>

        <div class="w-full max-w-sm bg-white p-8 rounded-[2.5rem] shadow-2xl shadow-gray-200/50 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-1">Registrasi</h3>
            <p class="text-sm text-gray-400 mb-6">Daftar sebagai Pengguna baru</p>

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="flex flex-col items-center mb-6">
                    <div class="relative w-24 h-24 bg-gray-50 rounded-[2rem] overflow-hidden border-2 border-dashed border-emerald-200 flex items-center justify-center group transition-all hover:border-emerald-400">
                        <svg id="placeholder-icon" class="w-8 h-8 text-emerald-300 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        
                        <input type="file" name="avatar" class="absolute inset-0 opacity-0 cursor-pointer z-20" onchange="previewImage(this)" accept="image/*">
                        
                        <img id="preview" class="absolute inset-0 w-full h-full object-cover hidden z-10" alt="Preview">
                    </div>
                    <span class="text-[10px] font-bold text-emerald-600 mt-2 uppercase tracking-wider">Pilih Foto Profil</span>
                    <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Nama Lengkap</label>
                    <input type="text" name="name" :value="old('name')" required autofocus class="w-full rounded-2xl border-gray-100 bg-gray-50 py-3 px-4 text-sm focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="Nama sesuai KTP">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Email</label>
                    <input type="email" name="email" :value="old('email')" required class="w-full rounded-2xl border-gray-100 bg-gray-50 py-3 px-4 text-sm focus:ring-emerald-500" placeholder="nama@email.com">
                </div>
<div>
    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">
        Alamat
    </label>

    <textarea name="address"
              required
              class="w-full rounded-2xl border-gray-100 bg-gray-50 py-3 px-4 text-sm focus:ring-emerald-500"
              placeholder="Masukkan alamat lengkap"></textarea>

    <x-input-error :messages="$errors->get('address')" class="mt-2" />
</div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Password</label>
                    <input type="password" name="password" required autocomplete="new-password" class="w-full rounded-2xl border-gray-100 bg-gray-50 py-3 px-4 text-sm focus:ring-emerald-500" placeholder="Buat sandi kuat">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Ulangi Password</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-2xl border-gray-100 bg-gray-50 py-3 px-4 text-sm focus:ring-emerald-500" placeholder="Ketik ulang sandi">
                </div>

                <button type="submit" class="w-full bg-emerald-600 py-4 rounded-2xl text-white font-bold shadow-lg shadow-emerald-100 active:scale-95 transition-all mt-4">
                    Daftar Sekarang
                </button>
            </form>

            <div class="mt-8 text-center border-t border-gray-50 pt-6">
                <p class="text-xs text-gray-500 font-medium">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-emerald-600 font-bold hover:underline">Login disini</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const icon = document.getElementById('placeholder-icon');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    icon.classList.add('hidden'); // Sembunyikan ikon plus
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-guest-layout>