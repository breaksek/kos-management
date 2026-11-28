
@extends('layouts.app')

@section('title', 'Detail Tipe Kamar')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <a href="{{ route('owner.room-types.index') }}"
               class="text-sm text-blue-600 hover:underline">
                ← Kembali ke Tipe Kamar
            </a>

            <h1 class="text-2xl font-bold text-gray-800 dark:text-white mt-3">
                Detail Tipe Kamar
            </h1>
        </div>

        <a href="{{ route('owner.room-types.edit', $roomType->id) }}"
           class="rounded-lg bg-amber-500 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-amber-600">
            Edit Tipe Kamar
        </a>
    </div>

    {{-- INFORMASI TIPE KAMAR --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Nama Tipe Kamar
            </p>

            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">
                {{ $roomType->name }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-6 border-t border-gray-200 dark:border-gray-700 pt-5">

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Harga Dasar
                </p>

                <p class="text-xl font-bold text-blue-600 mt-1">
                    Rp {{ number_format($roomType->base_price, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Jumlah Kamar
                </p>

                <p class="text-xl font-bold text-gray-800 dark:text-white mt-1">
                    {{ $roomType->rooms->count() }} kamar
                </p>
            </div>

        </div>

        <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-5">
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                Fasilitas
            </p>

            <div class="rounded-lg bg-gray-50 dark:bg-gray-700/50 p-4 text-gray-800 dark:text-gray-200 whitespace-pre-line">
                {{ $roomType->facilities }}
            </div>
        </div>

    </div>

    {{-- DAFTAR KAMAR --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">

        <div class="p-5 border-b border-gray-200 dark:border-gray-700">
            <h2 class="font-semibold text-gray-800 dark:text-white">
                Kamar dengan Tipe Ini
            </h2>
        </div>

        @if($roomType->rooms->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-3">No.</th>
                            <th class="px-5 py-3">Nomor Kamar</th>
                            <th class="px-5 py-3">Harga</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($roomType->rooms as $room)
                            <tr>
                                <td class="px-5 py-4 text-gray-500 dark:text-gray-400">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-800 dark:text-white">
                                    {{ $room->room_number }}
                                </td>

                                <td class="px-5 py-4 text-gray-800 dark:text-white">
                                    Rp {{ number_format($room->price, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    @php
                                        $roomStatusColors = [
                                            'available' => 'bg-green-100 text-green-700',
                                            'occupied' => 'bg-blue-100 text-blue-700',
                                            'maintenance' => 'bg-orange-100 text-orange-700',
                                        ];

                                        $roomStatusLabels = [
                                            'available' => 'Tersedia',
                                            'occupied' => 'Terisi',
                                            'maintenance' => 'Perbaikan',
                                        ];
                                    @endphp

                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $roomStatusColors[$room->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $roomStatusLabels[$room->status] ?? ucfirst($room->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                Belum ada kamar yang menggunakan tipe ini.
            </div>
        @endif

    </div>

</div>
@endsection
