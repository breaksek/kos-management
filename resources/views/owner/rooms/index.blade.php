<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Kamar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Manajemen Kamar</h1>
            <p class="text-gray-500">Kelola seluruh kamar kos.</p>
        </div>

        <a href="{{ route('owner.rooms.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            + Tambah Kamar
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-4">No</th>
                    <th class="p-4">Foto</th>
                    <th class="p-4">Nomor Kamar</th>
                    <th class="p-4">Tipe</th>
                    <th class="p-4">Harga</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($rooms as $room)
                    <tr class="border-t">
                        <td class="p-4">
                            {{ $rooms->firstItem() + $loop->index }}
                        </td>

                        <td class="p-4">
                            @if($room->photo)
                                <img src="{{ asset('storage/'.$room->photo) }}"
                                     class="w-16 h-12 object-cover rounded">
                            @else
                                <span class="text-gray-400">Tidak ada foto</span>
                            @endif
                        </td>

                        <td class="p-4 font-semibold">
                            {{ $room->room_number }}
                        </td>

                        <td class="p-4">
                            {{ $room->roomType->name }}
                        </td>

                        <td class="p-4">
                            Rp {{ number_format($room->price, 0, ',', '.') }}
                        </td>

                        <td class="p-4">
                            @php
                                $colors = [
                                    'available' => 'bg-green-100 text-green-700',
                                    'occupied' => 'bg-blue-100 text-blue-700',
                                    'maintenance' => 'bg-red-100 text-red-700',
                                ];
                            @endphp

                            <span class="px-3 py-1 rounded-full text-sm {{ $colors[$room->status] }}">
                                {{ ucfirst($room->status) }}
                            </span>
                        </td>

                        <td class="p-4">
                            <div class="flex gap-3">
                                <a href="{{ route('owner.rooms.show', $room) }}"
                                   class="text-blue-600">Detail</a>

                                <a href="{{ route('owner.rooms.edit', $room) }}"
                                   class="text-amber-600">Edit</a>

                                <form action="{{ route('owner.rooms.destroy', $room) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus kamar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-gray-500">
                            Belum ada kamar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $rooms->links() }}
    </div>

</div>
</body>
</html>