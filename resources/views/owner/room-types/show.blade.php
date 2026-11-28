<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tipe Kamar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-6">Detail Tipe Kamar</h1>

    <div class="space-y-4">
        <div>
            <p class="text-gray-500">Nama Tipe</p>
            <p class="font-semibold">{{ $roomType->name }}</p>
        </div>

        <div>
            <p class="text-gray-500">Fasilitas</p>
            <p>{{ $roomType->facilities }}</p>
        </div>

        <div>
            <p class="text-gray-500">Harga Dasar</p>
            <p class="font-semibold">
                Rp {{ number_format($roomType->base_price, 0, ',', '.') }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Jumlah Kamar</p>
            <p>{{ $roomType->rooms->count() }} kamar</p>
        </div>
    </div>

    <div class="flex gap-3 mt-6">
        <a href="{{ route('owner.room-types.edit', $roomType) }}"
            class="bg-amber-500 text-white px-5 py-2 rounded-lg">
            Edit
        </a>

        <a href="{{ route('owner.room-types.index') }}"
            class="bg-gray-200 px-5 py-2 rounded-lg">
            Kembali
        </a>
    </div>
</div>

</body>
</html>