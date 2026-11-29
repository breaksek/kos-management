@extends('layouts.app')

@section('title', 'Daftar Pembayaran')
@section('header', 'Daftar Pembayaran')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <a href="{{ route('owner.payments.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">
            + Buat Tagihan
        </a>
    </div>

    {{-- DAFTAR PEMBAYARAN --}}
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800 text-left text-sm">
                <thead class="bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-6 py-3.5">Invoice</th>
                        <th class="px-6 py-3.5">Penyewa</th>
                        <th class="px-6 py-3.5">Kamar</th>
                        <th class="px-6 py-3.5">Periode</th>
                        <th class="px-6 py-3.5">Nominal</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse($payments as $payment)
                        <tr class="transition hover:bg-slate-800/40">
                            <td class="whitespace-nowrap px-6 py-4 font-medium text-white">
                                {{ $payment->invoice_code }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="font-medium text-white">
                                    {{ $payment->tenant->user->name ?? '-' }}
                                </div>
                                <div class="text-xs text-slate-400">
                                    {{ $payment->tenant->user->email ?? '-' }}
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-slate-300">
                                {{ $payment->room->room_number ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-slate-300">
                                {{ \Carbon\Carbon::createFromDate(
                                    $payment->billing_year,
                                    $payment->billing_month,
                                    1
                                )->translatedFormat('F Y') }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 font-semibold text-white">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                @if($payment->status === 'paid')
                                    <span class="inline-flex rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-400 ring-1 ring-inset ring-emerald-500/30">
                                        Lunas
                                    </span>
                                @elseif($payment->status === 'pending_verification')
                                    <span class="inline-flex rounded-full bg-yellow-500/10 px-3 py-1 text-xs font-medium text-yellow-300 ring-1 ring-inset ring-yellow-500/30">
                                        Menunggu Verifikasi
                                    </span>
                                @elseif($payment->status === 'rejected')
                                    <span class="inline-flex rounded-full bg-red-500/10 px-3 py-1 text-xs font-medium text-red-400 ring-1 ring-inset ring-red-500/30">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-800 px-3 py-1 text-xs font-medium text-slate-300 ring-1 ring-inset ring-slate-700">
                                        Belum Dibayar
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-center">
                                <a href="{{ route('owner.payments.show', $payment) }}"
                                   class="font-medium text-blue-400 transition hover:text-blue-300 hover:underline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                Belum ada data pembayaran.
                                <div class="mt-2">
                                    <a href="{{ route('owner.payments.create') }}"
                                       class="font-medium text-blue-400 hover:text-blue-300 hover:underline">
                                        Buat tagihan pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="border-t border-slate-800 px-6 py-4">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection