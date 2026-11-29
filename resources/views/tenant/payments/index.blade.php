@extends('layouts.app')

@section('title', 'Tagihan Saya')
@section('header', 'Tagihan Saya')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-white">
            Tagihan Saya
        </h1>
        <p class="mt-1 text-sm text-slate-400">
            Lihat seluruh tagihan pembayaran kos kamu.
        </p>
    </div>

    @php
        $total = $payments->total();
        $unpaid = $payments->getCollection()->whereIn('status', ['unpaid', 'rejected'])->count();
        $pending = $payments->getCollection()->where('status', 'pending_verification')->count();
        $paid = $payments->getCollection()->where('status', 'paid')->count();
    @endphp

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Total Tagihan</p>
            <p class="mt-2 text-3xl font-bold text-white">
                {{ $total }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Belum Lunas</p>
            <p class="mt-2 text-3xl font-bold text-red-400">
                {{ $unpaid }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Lunas</p>
            <p class="mt-2 text-3xl font-bold text-emerald-400">
                {{ $paid }}
            </p>
        </div>

    </div>

    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="border-b border-slate-800 p-5">
            <h2 class="font-semibold text-white">
                Daftar Tagihan
            </h2>
        </div>

        @if($payments->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-800 bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">Invoice</th>
                            <th class="px-5 py-3.5">Kamar</th>
                            <th class="px-5 py-3.5">Periode</th>
                            <th class="px-5 py-3.5">Jumlah</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                        @foreach($payments as $payment)
                            <tr class="transition hover:bg-slate-800/40">
                                <td class="px-5 py-4 font-medium text-white">
                                    {{ $payment->invoice_code }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $payment->room->room_number ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ str_pad($payment->billing_month, 2, '0', STR_PAD_LEFT) }}/{{ $payment->billing_year }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-white">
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

                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusColors[$payment->status] ?? 'bg-slate-800 text-slate-300' }}">
                                        {{ $statusLabels[$payment->status] ?? ucfirst($payment->status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <a href="{{ route('tenant.payments.show', $payment->id) }}"
                                       class="font-medium text-blue-400 transition hover:text-blue-300 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($payments->hasPages())
                <div class="border-t border-slate-800 p-5">
                    {{ $payments->links() }}
                </div>
            @endif
        @else
            <div class="p-8 text-center text-slate-400">
                Belum ada tagihan pembayaran.
            </div>
        @endif

    </div>
</div>
@endsection