
@extends('layouts.app')

@section('title', 'Detail Kamar')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <a href="{{ route('owner.rooms.index') }}"
               class="text-sm text-blue-600 hover:underline">
                ← Kembali ke Daftar Kamar
            </a>

            <h1 class="text-2xl font-bold text-gray-800 dark:text-white mt-3">
                Detail Kamar {{ $room->room_number }}
            </h1>
        </div>

        <a href="{{ route('owner.rooms.edit', $room->id) }}"
           class="rounded-lg bg-amber-500 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-amber-600">
            Edit Kamar
        </a>
    </div>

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

    {{-- INFORMASI KAMAR --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">

        @if($room->photo)
            <img src="{{ asset('storage/' . $room->photo) }}"
                 alt="Foto kamar {{ $room->room_number }}"
                 class="w-full h-64 sm:h-80 object-cover">
        @else
            <div class="w-full h-52 bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-400">
                Foto kamar belum tersedia
            </div>
        @endif

        <div class="p-6">

            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Nomor Kamar
                    </p>

                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">
                        {{ $room->room_number }}
                    </h2>

                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{ $room->roomType->name ?? '-' }}
                    </p>
                </div>

                <span class="rounded-full px-4 py-2 text-sm font-medium w-fit {{ $statusColors[$room->status] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ $statusLabels[$room->status] ?? ucfirst($room->status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-6 border-t border-gray-200 dark:border-gray-700 pt-5">

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Harga Sewa
                    </p>

                    <p class="text-2xl font-bold text-blue-600 mt-1">
                        Rp {{ number_format($room->price, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Tipe Kamar
                    </p>

                    <p class="font-semibold text-gray-800 dark:text-white mt-1">
                        {{ $room->roomType->name ?? '-' }}
                    </p>
                </div>

            </div>

            @if($room->description)
                <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-5">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                        Deskripsi
                    </p>

                    <p class="text-gray-800 dark:text-gray-200 whitespace-pre-line">
                        {{ $room->description }}
                    </p>
                </div>
            @endif

            @if($room->roomType)
                <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-5">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                        Fasilitas Tipe Kamar
                    </p>

                    <div class="rounded-lg bg-gray-50 dark:bg-gray-700/50 p-4 text-gray-800 dark:text-gray-200 whitespace-pre-line">
                        {{ $room->roomType->facilities }}
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- DATA PENYEWA --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">

        <div class="p-5 border-b border-gray-200 dark:border-gray-700">
            <h2 class="font-semibold text-gray-800 dark:text-white">
                Riwayat Penyewa Kamar
            </h2>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Data penyewa yang terhubung dengan kamar ini.
            </p>
        </div>

        @if($room->tenants->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-3">No.</th>
                            <th class="px-5 py-3">Nama Penyewa</th>
                            <th class="px-5 py-3">Email</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($room->tenants as $tenant)
                            <tr>
                                <td class="px-5 py-4 text-gray-500 dark:text-gray-400">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-800 dark:text-white">
                                    {{ $tenant->user->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $tenant->user->email ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($tenant->status === 'active')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                            {{ ucfirst($tenant->status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                Belum ada data penyewa untuk kamar ini.
            </div>
        @endif

    </div>

</div>
@endsection
