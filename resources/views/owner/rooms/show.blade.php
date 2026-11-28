<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Kamar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Detail Kamar</h1>

    @if($room->photo)
        <img src="{{ asset('storage/'.$room->photo) }}"
             class="w-full h-64 object-cover rounded-lg mb-6">
    @endif

    <div class="space-y-4">
        <div>
            <p class="text-gray-500">Nomor Kamar</p>
            <p class="font-semibold">{{ $room->room_number }}</p>
        </div>

        <div>
            <p class="text-gray-500">Tipe Kamar</p>
            <p>{{ $room->roomType->name }}</p>
        </div>

        <div>
            <p class="text-gray-500">Harga Sewa</p>
            <p>Rp {{ number_format($room->price, 0, ',', '.') }}</p>
        </div>

        <div>
            <p class="text-gray-500">Status</p>
            <p>{{ ucfirst($room->status) }}</p>
        </div>

        <div>
            <p class="text-gray-500">Deskripsi</p>
            <p>{{ $room->description ?: '-' }}</p>
        </div>

        <div>
            <p class="text-gray-500">Daftar Penyewa</p>
            @forelse($room->tenants as $tenant)
                <p>{{ $tenant->user->name ?? 'Pengguna tidak ditemukan' }}
                    ({{ ucfirst($tenant->status) }})
                </p>
            @empty
                <p>Belum ada data penyewa.</p>
            @endforelse
        </div>
    </div>

    <div class="flex gap-3 mt-6">
        <a href="{{ route('owner.rooms.edit', $room) }}"
           class="bg-amber-500 text-white px-5 py-2 rounded-lg">
            Edit
        </a>

        <a href="{{ route('owner.rooms.index') }}"
           class="bg-gray-200 px-5 py-2 rounded-lg">
            Kembali
        </a>
    </div>
</div>

</body>
</html>