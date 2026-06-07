<x-app-layout>
    <div class="min-h-screen bg-white flex justify-center px-4 py-6">

        <div class="w-full max-w-sm">

            <!-- TITLE -->
            <h1 class="text-2xl font-bold text-black leading-tight">
                Laporkan segera masalahmu di sini!
            </h1>

            <p class="text-sm text-gray-500 mt-2 mb-6">
                Isi form dibawah ini dengan baik dan benar sehingga kami dapat
                memvalidasi dan menangani laporan anda secepatnya
            </p>

            <!-- ERROR -->
            @if ($errors->any())

                <div class="mb-4 bg-red-100 text-red-700 p-3 rounded-xl">

                    <ul class="text-sm space-y-1">

                        @foreach ($errors->all() as $error)

                            <li>• {{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <!-- FORM -->
            <form action="{{ route('reports.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <!-- JUDUL -->
                <div class="mb-4">

                    <label class="block text-sm font-semibold mb-2">
                        Judul Laporan
                    </label>

                    <input type="text"
                           name="title"
                           value="{{ old('title') }}"
                           class="w-full rounded-full border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none"
                           required>

                </div>

                <!-- KATEGORI -->
                <div class="mb-4">

                    <label class="block text-sm font-semibold mb-2">
                        Kategori
                    </label>

                    <select name="category_id"
                            class="w-full rounded-full border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none"
                            required>

                        <option value="">
                            Pilih Kategori
                        </option>

                        @foreach ($categories as $cat)

                            <option value="{{ $cat->id }}"
                                {{ old('category_id') == $cat->id ? 'selected' : '' }}>

                                {{ $cat->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- FOTO -->
                <div class="mb-4">

                    <label class="block text-sm font-semibold mb-2">
                        Bukti Laporan
                    </label>

                    <input type="file"
                           name="image"
                           accept="image/*"
                           onchange="previewImage(event)"
                           class="w-full border border-gray-300 rounded-xl px-3 py-2"
                           required>

                    <img id="preview"
                         class="mt-4 rounded-2xl w-full hidden border border-gray-200">

                </div>

                <!-- DESKRIPSI -->
                <div class="mb-4">

                    <label class="block text-sm font-semibold mb-2">
                        Deskripsi
                    </label>

                    <textarea name="description"
                              rows="5"
                              class="w-full rounded-2xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none"
                              required>{{ old('description') }}</textarea>

                </div>

                <!-- ALAMAT -->
                <div class="mb-4">

                    <label class="block text-sm font-semibold mb-2">
                        Alamat Kejadian
                    </label>

                    <textarea name="address"
                              id="address"
                              rows="4"
                              class="w-full rounded-2xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none"
                              placeholder="Alamat akan otomatis terisi..."
                              required>{{ old('address') }}</textarea>

                </div>

                <!-- HIDDEN LAT LNG -->
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

                <!-- STATUS -->
                <div class="mb-3">

                    <div id="location-status"
                         class="text-xs bg-yellow-100 text-yellow-700 px-4 py-3 rounded-2xl">

                        Sedang mendeteksi lokasi...

                    </div>

                </div>

                <!-- MAP -->
                <div class="mb-6">

                    <label class="block text-sm font-semibold mb-2">
                        Lokasi Peta
                    </label>

                    <div id="map"
                         class="w-full h-64 rounded-3xl border border-gray-300 overflow-hidden">
                    </div>

                </div>

                <!-- BUTTON -->
                <button type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white font-bold py-3 rounded-full transition">

                    Kirim Laporan

                </button>

            </form>

        </div>

    </div>

    <!-- LEAFLET CSS -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <!-- LEAFLET JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>

        // PREVIEW IMAGE
        function previewImage(event)
        {
            const preview = document.getElementById('preview');

            preview.src = URL.createObjectURL(event.target.files[0]);

            preview.classList.remove('hidden');
        }

        let map;
        let marker;

        document.addEventListener('DOMContentLoaded', function () {

            // DEFAULT MAP
            map = L.map('map').setView([-6.595038, 106.816635], 13);

            // SATELIT
            L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                {
                    attribution: 'Tiles © Esri'
                }
            ).addTo(map);

            // CEK GPS
            if (!navigator.geolocation) {

                document.getElementById('location-status').innerHTML =
                    'Browser tidak mendukung GPS';

                return;
            }

            // AMBIL LOKASI OTOMATIS
            navigator.geolocation.getCurrentPosition(

                function(position) {

                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    // SIMPAN LAT LNG
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;

                    // PIN MAP
                    marker = L.marker([lat, lng])
                        .addTo(map)
                        .bindPopup('Lokasi Anda')
                        .openPopup();

                    // FOKUS MAP
                    map.setView([lat, lng], 18);

                    // STATUS
                    document.getElementById('location-status').innerHTML =
                        'Lokasi berhasil dideteksi otomatis';

                    document.getElementById('location-status').className =
                        'text-xs bg-green-100 text-green-700 px-4 py-3 rounded-2xl';

                    // AUTO ALAMAT
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)

                        .then(response => response.json())

                        .then(data => {

                            if (data.display_name) {

                                document.getElementById('address').value =
                                    data.display_name;
                            }

                        });

                },

                function(error) {

                    document.getElementById('location-status').innerHTML =
                        'Lokasi gagal dideteksi';

                    document.getElementById('location-status').className =
                        'text-xs bg-red-100 text-red-700 px-4 py-3 rounded-2xl';

                },

                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }
            );

        });

    </script>

</x-app-layout>