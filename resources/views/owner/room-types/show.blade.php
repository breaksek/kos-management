@extends('layouts.app')

@section('title', 'Detail Tipe Kamar')
@section('header', 'Detail Tipe Kamar')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('owner.room-types.index') }}"
               class="inline-flex items-center gap-1 text-sm font-medium text-blue-400 transition hover:text-blue-300">
                &larr; Kembali ke Tipe Kamar
            </a>
        </div>

        <a href="{{ route('owner.room-types.edit', $roomType->id) }}"
           class="rounded-xl bg-amber-600 px-4 py-2.5 text-center text-sm font-semibold text-white shadow-lg shadow-amber-900/30 transition hover:bg-amber-500">
            Edit Tipe Kamar
        </a>
    </div>

    {{-- INFORMASI TIPE KAMAR --}}
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">

        <div>
            <p class="text-sm text-slate-400">
                Nama Tipe Kamar
            </p>

            <h2 class="mt-1 text-2xl font-bold text-white">
                {{ $roomType->name }}
            </h2>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 border-t border-slate-800 pt-5 sm:grid-cols-2">

            <div>
                <p class="text-sm text-slate-400">
                    Harga Dasar
                </p>

                <p class="mt-1 text-xl font-bold text-blue-400">
                    Rp {{ number_format($roomType->base_price, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">
                    Jumlah Kamar
                </p>

                <p class="mt-1 text-xl font-bold text-white">
                    {{ $roomType->rooms->count() }} kamar
                </p>
            </div>

        </div>

        <div class="mt-6 border-t border-slate-800 pt-5">
            <p class="mb-2 text-sm text-slate-400">
                Fasilitas
            </p>

            <div class="rounded-xl border border-slate-800 bg-slate-800/40 p-4 text-sm text-slate-200">
                {{ $roomType->facilities }}
            </div>
        </div>

    </div>

    {{-- DAFTAR KAMAR --}}
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="border-b border-slate-800 p-5">
            <h2 class="font-semibold text-white">
                Kamar dengan Tipe Ini
            </h2>
        </div>

        @if($roomType->rooms->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-800 bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">No.</th>
                            <th class="px-5 py-3.5">Nomor Kamar</th>
                            <th class="px-5 py-3.5">Harga</th>
                            <th class="px-5 py-3.5">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                        @foreach($roomType->rooms as $room)
                            <tr class="transition hover:bg-slate-800/40">
                                <td class="px-5 py-4 text-slate-400">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4 font-medium text-white">
                                    {{ $room->room_number }}
                                </td>

                                <td class="px-5 py-4 text-white">
                                    Rp {{ number_format($room->price, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    @php
                                        $roomStatusColors = [
                                            'available' => 'bg-emerald-500/10 text-emerald-400 ring-1 ring-inset ring-emerald-500/30',
                                            'occupied' => 'bg-blue-500/10 text-blue-400 ring-1 ring-inset ring-blue-500/30',
                                            'maintenance' => 'bg-amber-500/10 text-amber-400 ring-1 ring-inset ring-amber-500/30',
                                        ];

                                        $roomStatusLabels = [
                                            'available' => 'Tersedia',
                                            'occupied' => 'Terisi',
                                            'maintenance' => 'Perbaikan',
                                        ];
                                    @endphp

                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $roomStatusColors[$room->status] ?? 'bg-slate-800 text-slate-300' }}">
                                        {{ $roomStatusLabels[$room->status] ?? ucfirst($room->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-slate-400">
                Belum ada kamar yang menggunakan tipe ini.
            </div>
        @endif

    </div>

</div>
@endsection