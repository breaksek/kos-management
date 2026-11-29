@extends('layouts.app')

@section('title', 'Detail Kamar')
@section('header', 'Detail Kamar')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('owner.rooms.index') }}"
               class="inline-flex items-center gap-1 text-sm font-medium text-blue-400 transition hover:text-blue-300">
                &larr; Kembali ke Daftar Kamar
            </a>

            <h1 class="mt-3 text-2xl font-bold text-white">
                Detail Kamar {{ $room->room_number }}
            </h1>
        </div>

        <a href="{{ route('owner.rooms.edit', $room->id) }}"
           class="rounded-xl bg-amber-600 px-4 py-2.5 text-center text-sm font-semibold text-white shadow-lg shadow-amber-900/30 transition hover:bg-amber-500">
            Edit Kamar
        </a>
    </div>

    @php
        $statusColors = [
            'available' => 'bg-emerald-500/10 text-emerald-400 ring-1 ring-inset ring-emerald-500/30',
            'occupied' => 'bg-blue-500/10 text-blue-400 ring-1 ring-inset ring-blue-500/30',
            'maintenance' => 'bg-amber-500/10 text-amber-400 ring-1 ring-inset ring-amber-500/30',
        ];

        $statusLabels = [
            'available' => 'Tersedia',
            'occupied' => 'Terisi',
            'maintenance' => 'Perbaikan',
        ];
    @endphp

    {{-- INFORMASI KAMAR --}}
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        @if($room->photo)
            <img src="{{ asset('storage/' . $room->photo) }}"
                 alt="Foto kamar {{ $room->room_number }}"
                 class="h-64 w-full border-b border-slate-800 object-cover sm:h-80">
        @else
            <div class="flex h-52 w-full items-center justify-center border-b border-slate-800 bg-slate-800/40 text-sm text-slate-500">
                Foto kamar belum tersedia
            </div>
        @endif

        <div class="p-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-sm text-slate-400">
                        Nomor Kamar
                    </p>

                    <h2 class="mt-1 text-2xl font-bold text-white">
                        {{ $room->room_number }}
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        {{ $room->roomType->name ?? '-' }}
                    </p>
                </div>

                <span class="w-fit rounded-full px-3.5 py-1.5 text-sm font-medium {{ $statusColors[$room->status] ?? 'bg-slate-800 text-slate-300' }}">
                    {{ $statusLabels[$room->status] ?? ucfirst($room->status) }}
                </span>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-6 border-t border-slate-800 pt-5 sm:grid-cols-2">

                <div>
                    <p class="text-sm text-slate-400">
                        Harga Sewa
                    </p>

                    <p class="mt-1 text-2xl font-bold text-blue-400">
                        Rp {{ number_format($room->price, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">
                        Tipe Kamar
                    </p>

                    <p class="mt-1 font-semibold text-white">
                        {{ $room->roomType->name ?? '-' }}
                    </p>
                </div>

            </div>

            @if($room->description)
                <div class="mt-6 border-t border-slate-800 pt-5">
                    <p class="mb-2 text-sm text-slate-400">
                        Deskripsi
                    </p>

                    <p class="whitespace-pre-line text-sm text-slate-200">
                        {{ $room->description }}
                    </p>
                </div>
            @endif

            @if($room->roomType)
                <div class="mt-6 border-t border-slate-800 pt-5">
                    <p class="mb-2 text-sm text-slate-400">
                        Fasilitas Tipe Kamar
                    </p>

                    <div class="rounded-xl border border-slate-800 bg-slate-800/40 p-4 text-sm text-slate-200">
                        {{ $room->roomType->facilities }}
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- DATA PENYEWA --}}
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="border-b border-slate-800 p-5">
            <h2 class="font-semibold text-white">
                Riwayat Penyewa Kamar
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Data penyewa yang terhubung dengan kamar ini.
            </p>
        </div>

        @if($room->tenants->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-800 bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">No.</th>
                            <th class="px-5 py-3.5">Nama Penyewa</th>
                            <th class="px-5 py-3.5">Email</th>
                            <th class="px-5 py-3.5">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                        @foreach($room->tenants as $tenant)
                            <tr class="transition hover:bg-slate-800/40">
                                <td class="px-5 py-4 text-slate-400">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4 font-medium text-white">
                                    {{ $tenant->user->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $tenant->user->email ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($tenant->status === 'active')
                                        <span class="inline-flex rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-400 ring-1 ring-inset ring-emerald-500/30">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate-800 px-3 py-1 text-xs font-medium text-slate-300">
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
            <div class="p-8 text-center text-slate-400">
                Belum ada data penyewa untuk kamar ini.
            </div>
        @endif

    </div>

</div>
@endsection