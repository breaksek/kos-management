<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tipe Kamar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Tipe Kamar</h1>
            <p class="text-gray-500">Kelola tipe dan fasilitas kamar kos.</p>
        </div>

        <a href="{{ route('owner.room-types.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            + Tambah Tipe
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
                    <th class="p-4">Nama Tipe</th>
                    <th class="p-4">Fasilitas</th>
                    <th class="p-4">Harga Dasar</th>
                    <th class="p-4">Jumlah Kamar</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roomTypes as $type)
                    <tr class="border-t">
                        <td class="p-4">{{ $roomTypes->firstItem() + $loop->index }}</td>
                        <td class="p-4 font-semibold">{{ $type->name }}</td>
                        <td class="p-4">{{ $type->facilities }}</td>
                        <td class="p-4">
                            Rp {{ number_format($type->base_price, 0, ',', '.') }}
                        </td>
                        <td class="p-4">{{ $type->rooms_count }}</td>
                        <td class="p-4">
                            <div class="flex gap-2">
                                <a href="{{ route('owner.room-types.show', $type) }}"
                                   class="text-blue-600">Detail</a>

                                <a href="{{ route('owner.room-types.edit', $type) }}"
                                   class="text-amber-600">Edit</a>

                                <form action="{{ route('owner.room-types.destroy', $type) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus tipe kamar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">
                            Belum ada tipe kamar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $roomTypes->links() }}
    </div>
</div>

</body>
</html>