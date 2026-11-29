@extends('layouts.app')

@section('title', 'Tipe Kamar')
@section('header', 'Tipe Kamar')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('owner.room-types.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">
            + Tambah Tipe Kamar
        </a>
    </div>

    {{-- TABLE --}}
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="border-b border-slate-800 p-5">
            <h2 class="font-semibold text-white">
                Daftar Tipe Kamar
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Total {{ $roomTypes->total() }} tipe kamar
            </p>
        </div>

        @if($roomTypes->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-800 bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">No.</th>
                            <th class="px-5 py-3.5">Nama Tipe</th>
                            <th class="px-5 py-3.5">Fasilitas</th>
                            <th class="px-5 py-3.5">Harga Dasar</th>
                            <th class="px-5 py-3.5">Jumlah Kamar</th>
                            <th class="px-5 py-3.5">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                        @foreach($roomTypes as $roomType)
                            <tr class="transition hover:bg-slate-800/40">
                                <td class="px-5 py-4 text-slate-400">
                                    {{ $roomTypes->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-white">
                                    {{ $roomType->name }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    <div class="max-w-xs whitespace-pre-line">
                                        {{ $roomType->facilities }}
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-medium text-white">
                                    Rp {{ number_format($roomType->base_price, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-blue-500/10 px-3 py-1 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-500/30">
                                        {{ $roomType->rooms_count }} kamar
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('owner.room-types.show', $roomType->id) }}"
                                           class="font-medium text-blue-400 transition hover:text-blue-300 hover:underline">
                                            Detail
                                        </a>

                                        <a href="{{ route('owner.room-types.edit', $roomType->id) }}"
                                           class="font-medium text-amber-400 transition hover:text-amber-300 hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('owner.room-types.destroy', $roomType->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus tipe kamar ini?')">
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

            @if($roomTypes->hasPages())
                <div class="border-t border-slate-800 p-5">
                    {{ $roomTypes->links() }}
                </div>
            @endif
        @else
            <div class="p-10 text-center">
                <h3 class="font-semibold text-white">
                    Belum Ada Tipe Kamar
                </h3>
                <p class="mt-2 text-sm text-slate-400">
                    Tambahkan tipe kamar untuk mengelompokkan kamar kos.
                </p>

                <a href="{{ route('owner.room-types.create') }}"
                   class="mt-4 inline-block rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">
                    Tambah Tipe Kamar
                </a>
            </div>
        @endif

    </div>
</div>
@endsection