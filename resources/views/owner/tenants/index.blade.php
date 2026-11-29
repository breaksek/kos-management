@extends('layouts.app')

@section('title', 'Manajemen Penyewa')
@section('header', 'Manajemen Penyewa')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('owner.tenants.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">
            + Tambah Penyewa
        </a>
    </div>

    {{-- TABEL --}}
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="border-b border-slate-800 p-5">
            <h2 class="font-semibold text-white">
                Daftar Penyewa
            </h2>
        </div>

        @if($tenants->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="border-b border-slate-800 bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">No.</th>
                            <th class="px-5 py-3.5">Nama Penyewa</th>
                            <th class="px-5 py-3.5">Email</th>
                            <th class="px-5 py-3.5">Nomor Kamar</th>
                            <th class="px-5 py-3.5">Tanggal Masuk</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">

                        @foreach($tenants as $tenant)
                            <tr class="transition hover:bg-slate-800/40">

                                <td class="px-5 py-4 text-slate-400">
                                    {{ $tenants->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-semibold text-white">
                                        {{ $tenant->user->name ?? '-' }}
                                    </div>
                                    <div class="mt-1 text-xs text-slate-400">
                                        {{ $tenant->ktp_number }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $tenant->user->email ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-medium text-white">
                                        {{ $tenant->room->room_number ?? '-' }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-300">
                                    {{ \Carbon\Carbon::parse($tenant->start_date)->format('d/m/Y') }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($tenant->status === 'active')
                                        <span class="inline-flex rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-400 ring-1 ring-inset ring-emerald-500/30">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate-800 px-3 py-1 text-xs font-medium text-slate-300 ring-1 ring-inset ring-slate-700">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">

                                        <a href="{{ route('owner.tenants.show', $tenant->id) }}"
                                           class="font-medium text-blue-400 transition hover:text-blue-300 hover:underline">
                                            Detail
                                        </a>

                                        <a href="{{ route('owner.tenants.edit', $tenant->id) }}"
                                           class="font-medium text-amber-400 transition hover:text-amber-300 hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('owner.tenants.destroy', $tenant->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data penyewa ini?')">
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

            @if($tenants->hasPages())
                <div class="border-t border-slate-800 p-5">
                    {{ $tenants->links() }}
                </div>
            @endif

        @else
            <div class="p-10 text-center">
                <h3 class="font-semibold text-white">
                    Belum Ada Penyewa
                </h3>

                <p class="mt-2 text-sm text-slate-400">
                    Tambahkan penyewa untuk mulai mengelola penghuni kos.
                </p>

                <a href="{{ route('owner.tenants.create') }}"
                   class="mt-4 inline-block rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">
                    Tambah Penyewa
                </a>
            </div>
        @endif

    </div>
</div>
@endsection