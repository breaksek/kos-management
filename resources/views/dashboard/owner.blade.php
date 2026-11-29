@extends('layouts.app')

@section('title', 'Dashboard Pemilik Kos')
@section('header', 'Dashboard Pemilik Kos')

@section('content')
<div class="space-y-6">

    {{-- STATISTIK KAMAR --}}
    <div>
        <h2 class="mb-4 text-lg font-semibold text-white">
            Statistik Kamar
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Total Kamar</p>
                        <h3 class="mt-2 text-3xl font-bold text-white">
                            {{ $totalRooms }}
                        </h3>
                    </div>
                    <div class="rounded-lg bg-blue-500/10 p-3 text-blue-400 ring-1 ring-inset ring-blue-500/20">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21V5a2 2 0 012-2h14a2 2 0 012 2v16M3 21h18M7 7h2m-2 4h2m6-4h2m-2 4h2M9 21v-5h6v5"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Kamar Tersedia</p>
                        <h3 class="mt-2 text-3xl font-bold text-emerald-400">
                            {{ $availableRooms }}
                        </h3>
                    </div>
                    <div class="rounded-lg bg-emerald-500/10 p-3 text-emerald-400 ring-1 ring-inset ring-emerald-500/20">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Kamar Terisi</p>
                        <h3 class="mt-2 text-3xl font-bold text-blue-400">
                            {{ $occupiedRooms }}
                        </h3>
                    </div>
                    <div class="rounded-lg bg-blue-500/10 p-3 text-blue-400 ring-1 ring-inset ring-blue-500/20">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M12 7a4 4 0 11-8 0 4 4 0 018 0zm8 4a4 4 0 100-8"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Dalam Perbaikan</p>
                        <h3 class="mt-2 text-3xl font-bold text-amber-400">
                            {{ $maintenanceRooms }}
                        </h3>
                    </div>
                    <div class="rounded-lg bg-amber-500/10 p-3 text-amber-400 ring-1 ring-inset ring-amber-500/20">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a2 2 0 01-2 2v1m-2 5l-2 2m4-2l2 2M5 21h14"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- STATISTIK KEUANGAN DAN PENYEWA --}}
    <div>
        <h2 class="mb-4 text-lg font-semibold text-white">
            Ringkasan Kos
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <p class="text-sm text-slate-400">Penyewa Aktif</p>
                <h3 class="mt-2 text-3xl font-bold text-white">
                    {{ $totalTenants }}
                </h3>
                <p class="mt-2 text-xs text-slate-500">Total penghuni aktif</p>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <p class="text-sm text-slate-400">Tipe Kamar</p>
                <h3 class="mt-2 text-3xl font-bold text-white">
                    {{ $totalRoomTypes }}
                </h3>
                <p class="mt-2 text-xs text-slate-500">Jenis kamar tersedia</p>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <p class="text-sm text-slate-400">Total Transaksi</p>
                <h3 class="mt-2 text-3xl font-bold text-white">
                    {{ $totalPayments }}
                </h3>
                <p class="mt-2 text-xs text-slate-500">Seluruh data pembayaran</p>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <p class="text-sm text-slate-400">Total Pendapatan</p>
                <h3 class="mt-2 text-2xl font-bold text-emerald-400">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </h3>
                <p class="mt-2 text-xs text-slate-500">Dari pembayaran lunas</p>
            </div>

        </div>
    </div>

    {{-- TRANSAKSI TERBARU --}}
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="flex flex-col gap-3 border-b border-slate-800 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-white">Transaksi Terbaru</h2>
                <p class="mt-1 text-sm text-slate-400">Lima transaksi pembayaran terakhir</p>
            </div>

            <a href="{{ route('owner.payments.index') }}"
               class="text-sm font-medium text-blue-400 hover:text-blue-300">
                Lihat Semua →
            </a>
        </div>

        @if($recentPayments->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-800 bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">Invoice</th>
                            <th class="px-5 py-3.5">Penyewa</th>
                            <th class="px-5 py-3.5">Kamar</th>
                            <th class="px-5 py-3.5">Jumlah</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                        @foreach($recentPayments as $payment)
                            @php
                                $statusColors = [
                                    'unpaid' => 'bg-red-500/10 text-red-400 ring-1 ring-inset ring-red-500/30',
                                    'pending_verification' => 'bg-yellow-500/10 text-yellow-300 ring-1 ring-inset ring-yellow-500/30',
                                    'paid' => 'bg-emerald-500/10 text-emerald-400 ring-1 ring-inset ring-emerald-500/30',
                                    'rejected' => 'bg-orange-500/10 text-orange-400 ring-1 ring-inset ring-orange-500/30',
                                ];

                                $statusLabels = [
                                    'unpaid' => 'Belum Dibayar',
                                    'pending_verification' => 'Menunggu Verifikasi',
                                    'paid' => 'Lunas',
                                    'rejected' => 'Ditolak',
                                ];
                            @endphp

                            <tr class="transition hover:bg-slate-800/40">
                                <td class="px-5 py-4 font-medium text-white">
                                    {{ $payment->invoice_code }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $payment->tenant->user->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $payment->room->room_number ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-white">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $statusColors[$payment->status] ?? 'bg-slate-800 text-slate-300' }}">
                                        {{ $statusLabels[$payment->status] ?? ucfirst($payment->status) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-400">
                                    {{ $payment->created_at?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <a href="{{ route('owner.payments.show', $payment->id) }}"
                                       class="font-medium text-blue-400 hover:text-blue-300 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-slate-400">
                Belum ada transaksi pembayaran.
            </div>
        @endif

    </div>

    {{-- PENYEWA TERBARU --}}
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="flex flex-col gap-3 border-b border-slate-800 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-white">Penyewa Terbaru</h2>
                <p class="mt-1 text-sm text-slate-400">Lima data penyewa terakhir</p>
            </div>

            <a href="{{ route('owner.tenants.index') }}"
               class="text-sm font-medium text-blue-400 hover:text-blue-300">
                Lihat Semua →
            </a>
        </div>

        @if($recentTenants->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-800 bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">Nama Penyewa</th>
                            <th class="px-5 py-3.5">Email</th>
                            <th class="px-5 py-3.5">Nomor Kamar</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Tanggal Terdaftar</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                        @foreach($recentTenants as $tenant)
                            <tr class="transition hover:bg-slate-800/40">
                                <td class="px-5 py-4 font-medium text-white">
                                    {{ $tenant->user->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $tenant->user->email ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $tenant->room->room_number ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($tenant->status === 'active')
                                        <span class="inline-flex rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-400 ring-1 ring-inset ring-emerald-500/30">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate-800 px-2.5 py-1 text-xs font-medium text-slate-300">
                                            {{ ucfirst($tenant->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-400">
                                    {{ $tenant->created_at?->format('d/m/Y') ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-slate-400">
                Belum ada data penyewa.
            </div>
        @endif

    </div>

</div>
@endsection