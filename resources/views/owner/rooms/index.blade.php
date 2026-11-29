@extends('layouts.app')

@section('title', 'Manajemen Kamar')
@section('header', 'Manajemen Kamar')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('owner.rooms.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">
            + Tambah Kamar
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="border-b border-slate-800 p-5">
            <h2 class="font-semibold text-white">
                Daftar Kamar
            </h2>
        </div>

        @if($rooms->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-800 bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">No.</th>
                            <th class="px-5 py-3.5">Foto</th>
                            <th class="px-5 py-3.5">Nomor Kamar</th>
                            <th class="px-5 py-3.5">Tipe Kamar</th>
                            <th class="px-5 py-3.5">Harga</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                        @foreach($rooms as $room)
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

                            <tr class="transition hover:bg-slate-800/40">

                                <td class="px-5 py-4 text-slate-400">
                                    {{ $rooms->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($room->photo)
                                        <img src="{{ asset('storage/' . $room->photo) }}"
                                             alt="Foto kamar {{ $room->room_number }}"
                                             class="h-12 w-16 rounded-lg border border-slate-700 object-cover">
                                    @else
                                        <div class="flex h-12 w-16 items-center justify-center rounded-lg border border-slate-800 bg-slate-800/60 text-xs text-slate-500">
                                            No Foto
                                        </div>
                                    @endif
                                </td>

                                <td class="px-5 py-4 font-semibold text-white">
                                    {{ $room->room_number }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $room->roomType->name ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-medium text-white">
                                    Rp {{ number_format($room->price, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusColors[$room->status] ?? 'bg-slate-800 text-slate-300' }}">
                                        {{ $statusLabels[$room->status] ?? ucfirst($room->status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('owner.rooms.show', $room->id) }}"
                                           class="font-medium text-blue-400 transition hover:text-blue-300 hover:underline">
                                            Detail
                                        </a>

                                        <a href="{{ route('owner.rooms.edit', $room->id) }}"
                                           class="font-medium text-amber-400 transition hover:text-amber-300 hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('owner.rooms.destroy', $room->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="font-medium text-red-400 transition hover:text-red-300 hover:underline">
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

            @if($rooms->hasPages())
                <div class="border-t border-slate-800 p-5">
                    {{ $rooms->links() }}
                </div>
            @endif
        @else
            <div class="p-10 text-center">
                <h3 class="font-semibold text-white">
                    Belum Ada Kamar
                </h3>
                <p class="mt-2 text-sm text-slate-400">
                    Tambahkan kamar untuk mulai mengelola hunian kos.
                </p>

                <a href="{{ route('owner.rooms.create') }}"
                   class="mt-4 inline-block rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">
                    Tambah Kamar
                </a>
            </div>
        @endif

    </div>
</div>
@endsection