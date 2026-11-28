
@extends('layouts.app')

@section('title', 'Dashboard Pemilik Kos')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                Dashboard Pemilik Kos
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Selamat datang, {{ auth()->user()->name }}
            </p>
        </div>

        <div class="text-sm text-gray-500 dark:text-gray-400">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- STATISTIK KAMAR --}}
    <div>
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
            Statistik Kamar
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Total Kamar
                        </p>
                        <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-2">
                            {{ $totalRooms }}
                        </h3>
                    </div>
                    <div class="rounded-lg bg-blue-100 dark:bg-blue-900/40 p-3 text-blue-600 dark:text-blue-400">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21V5a2 2 0 012-2h14a2 2 0 012 2v16M3 21h18M7 7h2m-2 4h2m6-4h2m-2 4h2M9 21v-5h6v5"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Kamar Tersedia
                        </p>
                        <h3 class="text-3xl font-bold text-green-600 mt-2">
                            {{ $availableRooms }}
                        </h3>
                    </div>
                    <div class="rounded-lg bg-green-100 dark:bg-green-900/40 p-3 text-green-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Kamar Terisi
                        </p>
                        <h3 class="text-3xl font-bold text-blue-600 mt-2">
                            {{ $occupiedRooms }}
                        </h3>
                    </div>
                    <div class="rounded-lg bg-blue-100 dark:bg-blue-900/40 p-3 text-blue-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M12 7a4 4 0 11-8 0 4 4 0 018 0zm8 4a4 4 0 100-8"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Dalam Perbaikan
                        </p>
                        <h3 class="text-3xl font-bold text-orange-600 mt-2">
                            {{ $maintenanceRooms }}
                        </h3>
                    </div>
                    <div class="rounded-lg bg-orange-100 dark:bg-orange-900/40 p-3 text-orange-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a2 2 0 01-2 2v1m-2 5l-2 2m4-2l2 2M5 21h14"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- STATISTIK KEUANGAN DAN PENYEWA --}}
    <div>
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
            Ringkasan Kos
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Penyewa Aktif
                </p>
                <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-2">
                    {{ $totalTenants }}
                </h3>
                <p class="text-xs text-gray-500 mt-2">
                    Total penghuni aktif
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Tipe Kamar
                </p>
                <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-2">
                    {{ $totalRoomTypes }}
                </h3>
                <p class="text-xs text-gray-500 mt-2">
                    Jenis kamar tersedia
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Total Transaksi
                </p>
                <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-2">
                    {{ $totalPayments }}
                </h3>
                <p class="text-xs text-gray-500 mt-2">
                    Seluruh data pembayaran
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Total Pendapatan
                </p>
                <h3 class="text-2xl font-bold text-green-600 mt-2">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </h3>
                <p class="text-xs text-gray-500 mt-2">
                    Dari pembayaran lunas
                </p>
            </div>

        </div>
    </div>

    {{-- TRANSAKSI TERBARU --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 border-b border-gray-200 dark:border-gray-700">
            <div>
                <h2 class="font-semibold text-gray-800 dark:text-white">
                    Transaksi Terbaru
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Lima transaksi pembayaran terakhir
                </p>
            </div>

            <a href="{{ route('owner.payments.index') }}"
               class="text-sm font-medium text-blue-600 hover:text-blue-700">
                Lihat Semua
            </a>
        </div>

        @if($recentPayments->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-3">Invoice</th>
                            <th class="px-5 py-3">Penyewa</th>
                            <th class="px-5 py-3">Kamar</th>
                            <th class="px-5 py-3">Jumlah</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($recentPayments as $payment)
                            @php
                                $statusColors = [
                                    'unpaid' => 'bg-red-100 text-red-700',
                                    'pending_verification' => 'bg-yellow-100 text-yellow-700',
                                    'paid' => 'bg-green-100 text-green-700',
                                    'rejected' => 'bg-orange-100 text-orange-700',
                                ];

                                $statusLabels = [
                                    'unpaid' => 'Belum Dibayar',
                                    'pending_verification' => 'Menunggu Verifikasi',
                                    'paid' => 'Lunas',
                                    'rejected' => 'Ditolak',
                                ];
                            @endphp

                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-5 py-4 font-medium text-gray-800 dark:text-white">
                                    {{ $payment->invoice_code }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $payment->tenant->user->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $payment->room->room_number ?? '-' }}
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-800 dark:text-white whitespace-nowrap">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusColors[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $statusLabels[$payment->status] ?? ucfirst($payment->status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                    {{ $payment->created_at?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <a href="{{ route('owner.payments.show', $payment->id) }}"
                                       class="font-medium text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                Belum ada transaksi pembayaran.
            </div>
        @endif

    </div>

    {{-- PENYEWA TERBARU --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 border-b border-gray-200 dark:border-gray-700">
            <div>
                <h2 class="font-semibold text-gray-800 dark:text-white">
                    Penyewa Terbaru
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Lima data penyewa terakhir
                </p>
            </div>

            <a href="{{ route('owner.tenants.index') }}"
               class="text-sm font-medium text-blue-600 hover:text-blue-700">
                Lihat Semua
            </a>
        </div>

        @if($recentTenants->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-3">Nama Penyewa</th>
                            <th class="px-5 py-3">Email</th>
                            <th class="px-5 py-3">Nomor Kamar</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Tanggal Terdaftar</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($recentTenants as $tenant)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-5 py-4 font-medium text-gray-800 dark:text-white">
                                    {{ $tenant->user->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $tenant->user->email ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $tenant->room->room_number ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($tenant->status === 'active')
                                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                            {{ ucfirst($tenant->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                    {{ $tenant->created_at?->format('d/m/Y') ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                Belum ada data penyewa.
            </div>
        @endif

    </div>

</div>
@endsection
