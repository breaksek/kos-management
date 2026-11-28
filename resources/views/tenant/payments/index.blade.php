
@extends('layouts.app')

@section('title', 'Tagihan Saya')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
            Tagihan Saya
        </h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Lihat seluruh tagihan pembayaran kos kamu.
        </p>
    </div>

    @php
        $total = $payments->total();
        $unpaid = $payments->getCollection()->whereIn('status', ['unpaid', 'rejected'])->count();
        $pending = $payments->getCollection()->where('status', 'pending_verification')->count();
        $paid = $payments->getCollection()->where('status', 'paid')->count();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Tagihan</p>
            <p class="text-3xl font-bold text-gray-800 dark:text-white mt-2">
                {{ $total }}
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">Belum Lunas</p>
            <p class="text-3xl font-bold text-red-600 mt-2">
                {{ $unpaid }}
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">Lunas</p>
            <p class="text-3xl font-bold text-green-600 mt-2">
                {{ $paid }}
            </p>
        </div>

    </div>

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">

        <div class="p-5 border-b border-gray-200 dark:border-gray-700">
            <h2 class="font-semibold text-gray-800 dark:text-white">
                Daftar Tagihan
            </h2>
        </div>

        @if($payments->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-3">Invoice</th>
                            <th class="px-5 py-3">Kamar</th>
                            <th class="px-5 py-3">Periode</th>
                            <th class="px-5 py-3">Jumlah</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($payments as $payment)
                            <tr>
                                <td class="px-5 py-4 font-medium text-gray-800 dark:text-white">
                                    {{ $payment->invoice_code }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $payment->room->room_number ?? '-' }}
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

            <div class="p-5">
                {{ $payments->links() }}
            </div>
        @else
            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                Belum ada tagihan pembayaran.
            </div>
        @endif

    </div>
</div>
@endsection
