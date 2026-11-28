<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tipe Kamar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-6">Tambah Tipe Kamar</h1>

    <form action="{{ route('owner.room-types.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block mb-2 font-medium">Nama Tipe Kamar</label>
            <input type="text" name="name"
                value="{{ old('name') }}"
                class="w-full border rounded-lg p-3"
                placeholder="Contoh: Kamar VIP">

            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Fasilitas</label>
            <textarea name="facilities" rows="4"
                class="w-full border rounded-lg p-3"
                placeholder="AC, WiFi, kamar mandi dalam">{{ old('facilities') }}</textarea>

            @error('facilities')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block mb-2 font-medium">Harga Dasar (Rp)</label>
            <input type="number" name="base_price"
                value="{{ old('base_price') }}"
                min="0"
                class="w-full border rounded-lg p-3"
                placeholder="Contoh: 1500000">

            @error('base_price')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                Simpan
            </button>

            <a href="{{ route('owner.room-types.index') }}"
                class="bg-gray-200 px-5 py-2 rounded-lg">
                Kembali
            </a>
        </div>
    </form>
</div>

</body>
</html>