
@extends('layouts.app')

@section('title', 'Dashboard Penyewa')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                Dashboard Penyewa
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Selamat datang, {{ auth()->user()->name }}
            </p>
        </div>

        <a href="{{ route('tenant.payments.index') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            Lihat Tagihan
        </a>
    </div>

    @if($tenant)
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                Informasi Hunian
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Nama Penyewa</p>
                    <p class="font-semibold text-gray-800 dark:text-white mt-1">
                        {{ $tenant->user->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Nomor Kamar</p>
                    <p class="font-semibold text-gray-800 dark:text-white mt-1">
                        {{ $tenant->room->room_number ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tipe Kamar</p>
                    <p class="font-semibold text-gray-800 dark:text-white mt-1">
                        {{ $tenant->room->roomType->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Status Hunian</p>
                    <span class="inline-flex mt-1 rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                        {{ ucfirst($tenant->status) }}
                    </span>
                </div>
            </div>

            @if($tenant->room)
                <div class="mt-5 border-t border-gray-200 dark:border-gray-700 pt-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Harga Kamar
                    </p>
                    <p class="text-xl font-bold text-blue-600 mt-1">
                        Rp {{ number_format($tenant->room->price ?? 0, 0, ',', '.') }}
                    </p>
                </div>
            @endif
        </div>
    @else
        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-5 text-yellow-800">
            <p class="font-semibold">Belum ada data hunian aktif.</p>
            <p class="text-sm mt-1">
                Silakan hubungi pemilik kos untuk mendapatkan informasi hunian.
            </p>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total Tagihan
            </p>
            <p class="text-3xl font-bold text-gray-800 dark:text-white mt-2">
                {{ $totalPayments }}
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Tagihan Lunas
            </p>
            <p class="text-3xl font-bold text-green-600 mt-2">
                {{ $paidPayments }}
            </p>
        </div>

    </div>

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">

        <div class="flex items-center justify-between p-5 border-b border-gray-200 dark:border-gray-700">
            <h2 class="font-semibold text-gray-800 dark:text-white">
                Tagihan Terbaru
            </h2>

            <a href="{{ route('tenant.payments.index') }}"
               class="text-sm font-medium text-blue-600 hover:text-blue-700">
                Lihat Semua
            </a>
        </div>

        @if($recentPayments->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-3">Kode Invoice</th>
                            <th class="px-5 py-3">Periode</th>
                            <th class="px-5 py-3">Jumlah</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($recentPayments as $payment)
                            <tr>
                                <td class="px-5 py-4 font-medium text-gray-800 dark:text-white">
                                    {{ $payment->invoice_code }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $payment->billing_month }}/{{ $payment->billing_year }}
                                </td>

                                <td class="px-5 py-4 text-gray-800 dark:text-white">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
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

                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusColors[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $statusLabels[$payment->status] ?? ucfirst($payment->status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <a href="{{ route('tenant.payments.show', $payment->id) }}"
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
                Belum ada tagihan.
            </div>
        @endif
    </div>

</div>
@endsection
