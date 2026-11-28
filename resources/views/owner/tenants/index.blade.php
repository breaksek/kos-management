
@extends('layouts.app')

@section('title', 'Daftar Penyewa')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                Manajemen Penyewa
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Kelola data penyewa dan kamar yang ditempati.
            </p>
        </div>

        <a href="{{ route('owner.tenants.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-700">
            + Tambah Penyewa
        </a>
    </div>

    {{-- NOTIFIKASI --}}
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

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total Penyewa
            </p>
            <h2 class="text-3xl font-bold text-gray-800 dark:text-white mt-2">
                {{ $tenants->total() }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Data Halaman Ini
            </p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">
                {{ $tenants->count() }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Halaman
            </p>
            <h2 class="text-3xl font-bold text-gray-800 dark:text-white mt-2">
                {{ $tenants->currentPage() }}/{{ $tenants->lastPage() }}
            </h2>
        </div>

    </div>

    {{-- TABEL --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">

        <div class="p-5 border-b border-gray-200 dark:border-gray-700">
            <h2 class="font-semibold text-gray-800 dark:text-white">
                Daftar Penyewa
            </h2>
        </div>

        @if($tenants->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-3">No.</th>
                            <th class="px-5 py-3">Nama Penyewa</th>
                            <th class="px-5 py-3">Email</th>
                            <th class="px-5 py-3">Nomor Kamar</th>
                            <th class="px-5 py-3">Tanggal Masuk</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                        @foreach($tenants as $tenant)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">

                                <td class="px-5 py-4 text-gray-500 dark:text-gray-400">
                                    {{ $tenants->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-semibold text-gray-800 dark:text-white">
                                        {{ $tenant->user->name ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        {{ $tenant->ktp_number }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $tenant->user->email ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-medium text-gray-800 dark:text-white">
                                        {{ $tenant->room->room_number ?? '-' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($tenant->start_date)->format('d/m/Y') }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($tenant->status === 'active')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">

                                        <a href="{{ route('owner.tenants.show', $tenant->id) }}"
                                           class="text-blue-600 font-medium hover:underline">
                                            Detail
                                        </a>

                                        <a href="{{ route('owner.tenants.edit', $tenant->id) }}"
                                           class="text-amber-600 font-medium hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('owner.tenants.destroy', $tenant->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data penyewa ini?')">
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
                {{ $tenants->links() }}
            </div>

        @else
            <div class="p-10 text-center">
                <h3 class="font-semibold text-gray-800 dark:text-white">
                    Belum Ada Penyewa
                </h3>

                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    Tambahkan penyewa untuk mulai mengelola penghuni kos.
                </p>

                <a href="{{ route('owner.tenants.create') }}"
                   class="inline-block mt-4 rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                    Tambah Penyewa
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
