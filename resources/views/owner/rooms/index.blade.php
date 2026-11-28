
@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                Manajemen Kamar
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Kelola seluruh kamar kos.
            </p>
        </div>

        <a href="{{ route('owner.rooms.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-700">
            + Tambah Kamar
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Kamar</p>
            <h2 class="text-3xl font-bold text-gray-800 dark:text-white mt-2">
                {{ $rooms->total() }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">Kamar pada Halaman Ini</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">
                {{ $rooms->count() }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">Halaman</p>
            <h2 class="text-3xl font-bold text-gray-800 dark:text-white mt-2">
                {{ $rooms->currentPage() }}/{{ $rooms->lastPage() }}
            </h2>
        </div>

    </div>

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">

        <div class="p-5 border-b border-gray-200 dark:border-gray-700">
            <h2 class="font-semibold text-gray-800 dark:text-white">
                Daftar Kamar
            </h2>
        </div>

        @if($rooms->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-3">No.</th>
                            <th class="px-5 py-3">Foto</th>
                            <th class="px-5 py-3">Nomor Kamar</th>
                            <th class="px-5 py-3">Tipe Kamar</th>
                            <th class="px-5 py-3">Harga</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($rooms as $room)
                            @php
                                $statusColors = [
                                    'available' => 'bg-green-100 text-green-700',
                                    'occupied' => 'bg-blue-100 text-blue-700',
                                    'maintenance' => 'bg-orange-100 text-orange-700',
                                ];

                                $statusLabels = [
                                    'available' => 'Tersedia',
                                    'occupied' => 'Terisi',
                                    'maintenance' => 'Perbaikan',
                                ];
                            @endphp

                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">

                                <td class="px-5 py-4 text-gray-500 dark:text-gray-400">
                                    {{ $rooms->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($room->photo)
                                        <img src="{{ asset('storage/' . $room->photo) }}"
                                             alt="Foto kamar {{ $room->room_number }}"
                                             class="w-16 h-12 rounded-lg object-cover">
                                    @else
                                        <div class="w-16 h-12 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-xs text-gray-400">
                                            No Foto
                                        </div>
                                    @endif
                                </td>

                                <td class="px-5 py-4 font-semibold text-gray-800 dark:text-white">
                                    {{ $room->room_number }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $room->roomType->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-800 dark:text-white whitespace-nowrap">
                                    Rp {{ number_format($room->price, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusColors[$room->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $statusLabels[$room->status] ?? ucfirst($room->status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('owner.rooms.show', $room->id) }}"
                                           class="text-blue-600 font-medium hover:underline">
                                            Detail
                                        </a>

                                        <a href="{{ route('owner.rooms.edit', $room->id) }}"
                                           class="text-amber-600 font-medium hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('owner.rooms.destroy', $room->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 font-medium hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-5">
                {{ $rooms->links() }}
            </div>
        @else
            <div class="p-10 text-center">
                <h3 class="font-semibold text-gray-800 dark:text-white">
                    Belum Ada Kamar
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    Tambahkan kamar untuk mulai mengelola hunian kos.
                </p>

                <a href="{{ route('owner.rooms.create') }}"
                   class="inline-block mt-4 rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                    Tambah Kamar
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
