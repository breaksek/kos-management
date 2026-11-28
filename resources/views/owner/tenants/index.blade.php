<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Data Penyewa</h1>
            <p class="text-gray-600">Kelola data penghuni kos.</p>
        </div>
        <a href="{{ route('owner.tenants.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            + Tambah Penyewa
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

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3">No.</th>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Nomor Kamar</th>
                    <th class="p-3">Tanggal Masuk</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenants as $tenant)
                    <tr class="border-t">
                        <td class="p-3">{{ $loop->iteration + ($tenants->currentPage() - 1) * $tenants->perPage() }}</td>
                        <td class="p-3 font-medium">{{ $tenant->user->name }}</td>
                        <td class="p-3">{{ $tenant->user->email }}</td>
                        <td class="p-3">{{ $tenant->room->room_number }}</td>
                        <td class="p-3">{{ $tenant->start_date->format('d-m-Y') }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs
                                {{ $tenant->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700' }}">
                                {{ ucfirst($tenant->status) }}
                            </span>
                        </td>
                        <td class="p-3 whitespace-nowrap">
                            <a href="{{ route('owner.tenants.show', $tenant) }}"
                               class="text-blue-600">Detail</a>
                            <a href="{{ route('owner.tenants.edit', $tenant) }}"
                               class="text-yellow-600 ml-2">Edit</a>
                            <form action="{{ route('owner.tenants.destroy', $tenant) }}"
                                  method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus penyewa ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 ml-2">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-gray-500">
                            Belum ada data penyewa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $tenants->links() }}</div>
</div>
</body>
</html>