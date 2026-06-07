<x-app-layout>

<div class="max-w-2xl mx-auto p-6">

    <h1 class="text-2xl font-black mb-6">
        Edit Laporan
    </h1>

    <form action="{{ route('reports.update', $report->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- JUDUL -->
        <div class="mb-4">

            <label class="font-bold text-sm">
                Judul
            </label>

            <input type="text"
                   name="title"
                   value="{{ $report->title }}"
                   class="w-full border rounded-2xl px-4 py-3 mt-2">

        </div>

        <!-- KATEGORI -->
        <div class="mb-4">

            <label class="font-bold text-sm">
                Kategori
            </label>

            <select name="category_id"
                    class="w-full border rounded-2xl px-4 py-3 mt-2">

                @foreach($categories as $cat)

                    <option value="{{ $cat->id }}"
                        {{ $report->category_id == $cat->id ? 'selected' : '' }}>

                        {{ $cat->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <!-- DESKRIPSI -->
        <div class="mb-4">

            <label class="font-bold text-sm">
                Deskripsi
            </label>

            <textarea name="description"
                      rows="5"
                      class="w-full border rounded-2xl px-4 py-3 mt-2">{{ $report->description }}</textarea>

        </div>

        <!-- ALAMAT -->
        <div class="mb-4">

            <label class="font-bold text-sm">
                Alamat
            </label>

            <input type="text"
                   name="address"
                   value="{{ $report->address }}"
                   class="w-full border rounded-2xl px-4 py-3 mt-2">

        </div>

        <!-- FOTO -->
        <div class="mb-6">

            <label class="font-bold text-sm">
                Ganti Foto
            </label>

            <input type="file"
                   name="image"
                   class="w-full border rounded-2xl px-4 py-3 mt-2">

        </div>

        <!-- LAT LONG -->
        <input type="hidden"
               name="latitude"
               value="{{ $report->latitude }}">

        <input type="hidden"
               name="longitude"
               value="{{ $report->longitude }}">

        <!-- BUTTON -->
        <button
            class="bg-lime-600 hover:bg-lime-700 text-white px-6 py-3 rounded-2xl font-black">

            UPDATE LAPORAN

        </button>

    </form>

</div>

</x-app-layout>