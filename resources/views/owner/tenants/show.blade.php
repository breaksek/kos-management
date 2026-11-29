@extends('layouts.app')

@section('title', 'Detail Penyewa')
@section('header', 'Detail Penyewa')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <a href="{{ route('owner.tenants.index') }}"
               class="inline-flex items-center gap-1 text-sm font-medium text-blue-400 transition hover:text-blue-300">
                &larr; Kembali ke Daftar Penyewa
            </a>
        </div>

        <a href="{{ route('owner.tenants.edit', $tenant->id) }}"
           class="rounded-xl bg-amber-600 px-4 py-2.5 text-center text-sm font-semibold text-white shadow-lg shadow-amber-900/30 transition hover:bg-amber-500">
            Edit Penyewa
        </a>

    </div>

    {{-- PROFIL PENYEWA --}}
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">

            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-600/20 text-2xl font-bold text-blue-400 ring-1 ring-inset ring-blue-500/30">
                {{ strtoupper(substr($tenant->user->name ?? 'P', 0, 1)) }}
            </div>

            <div class="flex-1">
                <h2 class="text-xl font-bold text-white">
                    {{ $tenant->user->name ?? '-' }}
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    {{ $tenant->user->email ?? '-' }}
                </p>
            </div>

            @if($tenant->status === 'active')
                <span class="w-fit rounded-full bg-emerald-500/10 px-3.5 py-1.5 text-sm font-medium text-emerald-400 ring-1 ring-inset ring-emerald-500/30">
                    Aktif
                </span>
            @else
                <span class="w-fit rounded-full bg-slate-800 px-3.5 py-1.5 text-sm font-medium text-slate-300 ring-1 ring-inset ring-slate-700">
                    Tidak Aktif
                </span>
            @endif

        </div>

        <div class="mt-7 grid grid-cols-1 gap-6 border-t border-slate-800 pt-6 sm:grid-cols-2">

            <div>
                <p class="text-sm text-slate-400">
                    Nomor KTP
                </p>
                <p class="mt-1 font-semibold text-white">
                    {{ $tenant->ktp_number }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">
                    Kontak
                </p>
                <p class="mt-1 font-semibold text-white">
                    {{ $tenant->emergency_contact }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">
                    Tanggal Mulai Menyewa
                </p>
                <p class="mt-1 font-semibold text-white">
                    {{ \Carbon\Carbon::parse($tenant->start_date)->format('d F Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">
                    Nomor Kamar
                </p>
                <p class="mt-1 font-semibold text-white">
                    {{ $tenant->room->room_number ?? '-' }}
                </p>
            </div>

        </div>

    </div>

    {{-- INFORMASI KAMAR --}}
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">

        <h2 class="mb-5 font-semibold text-white">
            Informasi Kamar
        </h2>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

            <div>
                <p class="text-sm text-slate-400">
                    Nomor Kamar
                </p>
                <p class="mt-1 font-semibold text-white">
                    {{ $tenant->room->room_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">
                    Tipe Kamar
                </p>
                <p class="mt-1 font-semibold text-white">
                    {{ $tenant->room->roomType->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">
                    Harga Sewa
                </p>
                <p class="mt-1 font-semibold text-blue-400">
                    Rp {{ number_format($tenant->room->price ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">
                    Status Kamar
                </p>
                <p class="mt-1 font-semibold text-white">
                    {{ ucfirst($tenant->room->status ?? '-') }}
                </p>
            </div>

        </div>

    </div>

    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="border-b border-slate-800 p-5">
            <h2 class="font-semibold text-white">
                Riwayat Pembayaran
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Daftar transaksi pembayaran penyewa.
            </p>
        </div>

        @if($tenant->payments->count())

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="border-b border-slate-800 bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">No.</th>
                            <th class="px-5 py-3.5">Kode Invoice</th>
                            <th class="px-5 py-3.5">Periode</th>
                            <th class="px-5 py-3.5">Jumlah</th>
                            <th class="px-5 py-3.5">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">

                        @foreach($tenant->payments as $payment)
                            @php
                                $paymentColors = [
                                    'unpaid' => 'bg-red-500/10 text-red-400 ring-1 ring-inset ring-red-500/30',
                                    'pending_verification' => 'bg-yellow-500/10 text-yellow-300 ring-1 ring-inset ring-yellow-500/30',
                                    'paid' => 'bg-emerald-500/10 text-emerald-400 ring-1 ring-inset ring-emerald-500/30',
                                    'rejected' => 'bg-slate-800 text-slate-300 ring-1 ring-inset ring-slate-700',
                                ];

                                $paymentLabels = [
                                    'unpaid' => 'Belum Dibayar',
                                    'pending_verification' => 'Menunggu Verifikasi',
                                    'paid' => 'Lunas',
                                    'rejected' => 'Ditolak',
                                ];
                            @endphp

                            <tr class="transition hover:bg-slate-800/40">
                                <td class="px-5 py-4 text-slate-400">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4 font-medium text-white">
                                    {{ $payment->invoice_code }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ str_pad($payment->billing_month, 2, '0', STR_PAD_LEFT) }}/{{ $payment->billing_year }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-medium text-white">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $paymentColors[$payment->status] ?? 'bg-slate-800 text-slate-300' }}">
                                        {{ $paymentLabels[$payment->status] ?? ucfirst($payment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        @else
            <div class="p-8 text-center text-slate-400">
                Belum ada riwayat pembayaran.
            </div>
        @endif

    </div>

</div>
@endsection