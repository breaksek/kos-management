
@extends('layouts.app')

@section('title', 'Detail Penyewa')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <a href="{{ route('owner.tenants.index') }}"
               class="text-sm text-blue-600 hover:underline">
                ← Kembali ke Daftar Penyewa
            </a>

            <h1 class="text-2xl font-bold text-gray-800 dark:text-white mt-3">
                Detail Penyewa
            </h1>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Informasi lengkap data penyewa kos.
            </p>
        </div>

        <a href="{{ route('owner.tenants.edit', $tenant->id) }}"
           class="rounded-lg bg-amber-500 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-amber-600">
            Edit Penyewa
        </a>

    </div>

    {{-- PROFIL PENYEWA --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">

        <div class="flex flex-col sm:flex-row sm:items-center gap-4">

            <div class="w-16 h-16 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-2xl font-bold">
                {{ strtoupper(substr($tenant->user->name ?? 'P', 0, 1)) }}
            </div>

            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                    {{ $tenant->user->name ?? '-' }}
                </h2>

                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ $tenant->user->email ?? '-' }}
                </p>
            </div>

            @if($tenant->status === 'active')
                <span class="rounded-full bg-green-100 px-4 py-2 text-sm font-medium text-green-700 w-fit">
                    Aktif
                </span>
            @else
                <span class="rounded-full bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 w-fit">
                    Tidak Aktif
                </span>
            @endif

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-7 border-t border-gray-200 dark:border-gray-700 pt-6">

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Nomor KTP
                </p>
                <p class="font-semibold text-gray-800 dark:text-white mt-1">
                    {{ $tenant->ktp_number }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Kontak Darurat
                </p>
                <p class="font-semibold text-gray-800 dark:text-white mt-1">
                    {{ $tenant->emergency_contact }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Tanggal Mulai Menyewa
                </p>
                <p class="font-semibold text-gray-800 dark:text-white mt-1">
                    {{ \Carbon\Carbon::parse($tenant->start_date)->format('d F Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Nomor Kamar
                </p>
                <p class="font-semibold text-gray-800 dark:text-white mt-1">
                    {{ $tenant->room->room_number ?? '-' }}
                </p>
            </div>

        </div>

    </div>

    {{-- INFORMASI KAMAR --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">

        <h2 class="font-semibold text-gray-800 dark:text-white mb-5">
            Informasi Kamar
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Nomor Kamar
                </p>
                <p class="font-semibold text-gray-800 dark:text-white mt-1">
                    {{ $tenant->room->room_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Tipe Kamar
                </p>
                <p class="font-semibold text-gray-800 dark:text-white mt-1">
                    {{ $tenant->room->roomType->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Harga Sewa
                </p>
                <p class="font-semibold text-blue-600 mt-1">
                    Rp {{ number_format($tenant->room->price ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Status Kamar
                </p>
                <p class="font-semibold text-gray-800 dark:text-white mt-1">
                    {{ ucfirst($tenant->room->status ?? '-') }}
                </p>
            </div>

        </div>

    </div>

    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">

        <div class="p-5 border-b border-gray-200 dark:border-gray-700">
            <h2 class="font-semibold text-gray-800 dark:text-white">
                Riwayat Pembayaran
            </h2>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Daftar transaksi pembayaran penyewa.
            </p>
        </div>

        @if($tenant->payments->count())

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-3">No.</th>
                            <th class="px-5 py-3">Kode Invoice</th>
                            <th class="px-5 py-3">Periode</th>
                            <th class="px-5 py-3">Jumlah</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                        @foreach($tenant->payments as $payment)
                            @php
                                $paymentColors = [
                                    'unpaid' => 'bg-red-100 text-red-700',
                                    'pending_verification' => 'bg-yellow-100 text-yellow-700',
                                    'paid' => 'bg-green-100 text-green-700',
                                    'rejected' => 'bg-gray-100 text-gray-700',
                                ];

                                $paymentLabels = [
                                    'unpaid' => 'Belum Dibayar',
                                    'pending_verification' => 'Menunggu Verifikasi',
                                    'paid' => 'Lunas',
                                    'rejected' => 'Ditolak',
                                ];
                            @endphp

                            <tr>
                                <td class="px-5 py-4 text-gray-500 dark:text-gray-400">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-800 dark:text-white">
                                    {{ $payment->invoice_code }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ str_pad($payment->billing_month, 2, '0', STR_PAD_LEFT) }}/{{ $payment->billing_year }}
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-800 dark:text-white whitespace-nowrap">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $paymentColors[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $paymentLabels[$payment->status] ?? ucfirst($payment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        @else
            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                Belum ada riwayat pembayaran.
            </div>
        @endif

    </div>

</div>
@endsection
