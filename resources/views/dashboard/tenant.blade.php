@extends('layouts.app')

@section('title', 'Dashboard Penyewa')
@section('header', 'Dashboard Penyewa')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Selamat datang, {{ auth()->user()->name }}
            </h1>
        </div>

        <a href="{{ route('tenant.payments.index') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">
            Lihat Tagihan
        </a>
    </div>

    @if($tenant)
        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <h2 class="mb-4 text-lg font-semibold text-white">
                Informasi Hunian
            </h2>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="text-sm text-slate-400">Nama Penyewa</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ $tenant->user->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Nomor Kamar</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ $tenant->room->room_number ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Tipe Kamar</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ $tenant->room->roomType->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Status Hunian</p>
                    <span class="mt-1 inline-flex rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-400 ring-1 ring-inset ring-emerald-500/30">
                        {{ ucfirst($tenant->status) }}
                    </span>
                </div>
            </div>

            @if($tenant->room)
                <div class="mt-5 border-t border-slate-800 pt-4">
                    <p class="text-sm text-slate-400">Harga Kamar</p>
                    <p class="mt-1 text-xl font-bold text-blue-400">
                        Rp {{ number_format($tenant->room->price ?? 0, 0, ',', '.') }}
                    </p>
                </div>
            @endif
        </div>
    @else
        <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 p-5 text-amber-200">
            <p class="font-semibold">Belum ada data hunian aktif.</p>
            <p class="mt-1 text-sm text-amber-300/90">
                Silakan hubungi pemilik kos untuk mendapatkan informasi hunian.
            </p>
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="flex items-center justify-between border-b border-slate-800 p-5">
            <h2 class="font-semibold text-white">Tagihan Terbaru</h2>
        </div>

        @if($recentPayments->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-800 bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">Kode Invoice</th>
                            <th class="px-5 py-3.5">Periode</th>
                            <th class="px-5 py-3.5">Jumlah</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                        @foreach($recentPayments as $payment)
                            <tr class="transition hover:bg-slate-800/40">
                                <td class="px-5 py-4 font-medium text-white">
                                    {{ $payment->invoice_code }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $payment->billing_month }}/{{ $payment->billing_year }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-white">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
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

                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $statusColors[$payment->status] ?? 'bg-slate-800 text-slate-300' }}">
                                        {{ $statusLabels[$payment->status] ?? ucfirst($payment->status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <a href="{{ route('tenant.payments.show', $payment->id) }}"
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
                Belum ada tagihan.
            </div>
        @endif
    </div>

</div>
@endsection