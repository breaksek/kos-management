
@extends('layouts.app')

@section('title', 'Tipe Kamar')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                Tipe Kamar
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Kelola tipe kamar dan fasilitas kos.
            </p>
        </div>

        <a href="{{ route('owner.room-types.create') }}"
           class="inline-flex justify-center items-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            + Tambah Tipe Kamar
        </a>
    </div>

    {{-- FLASH MESSAGE --}}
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

    {{-- TABLE --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">

        <div class="p-5 border-b border-gray-200 dark:border-gray-700">
            <h2 class="font-semibold text-gray-800 dark:text-white">
                Daftar Tipe Kamar
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Total {{ $roomTypes->total() }} tipe kamar
            </p>
        </div>

        @if($roomTypes->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-3">No.</th>
                            <th class="px-5 py-3">Nama Tipe</th>
                            <th class="px-5 py-3">Fasilitas</th>
                            <th class="px-5 py-3">Harga Dasar</th>
                            <th class="px-5 py-3">Jumlah Kamar</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($roomTypes as $roomType)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-5 py-4 text-gray-500 dark:text-gray-400">
                                    {{ $roomTypes->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-gray-800 dark:text-white">
                                    {{ $roomType->name }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    <div class="max-w-xs whitespace-pre-line">
                                        {{ $roomType->facilities }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-800 dark:text-white whitespace-nowrap">
                                    Rp {{ number_format($roomType->base_price, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                                        {{ $roomType->rooms_count }} kamar
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('owner.room-types.show', $roomType->id) }}"
                                           class="font-medium text-blue-600 hover:underline">
                                            Detail
                                        </a>

                                        <a href="{{ route('owner.room-types.edit', $roomType->id) }}"
                                           class="font-medium text-amber-600 hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('owner.room-types.destroy', $roomType->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus tipe kamar ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="font-medium text-red-600 hover:underline">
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
                {{ $roomTypes->links() }}
            </div>
        @else
            <div class="p-10 text-center">
                <h3 class="font-semibold text-gray-800 dark:text-white">
                    Belum Ada Tipe Kamar
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    Tambahkan tipe kamar untuk mengelompokkan kamar kos.
                </p>

                <a href="{{ route('owner.room-types.create') }}"
                   class="inline-block mt-4 rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                    Tambah Tipe Kamar
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
