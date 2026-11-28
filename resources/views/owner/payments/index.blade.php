@extends('layouts.app')

@section('title', 'Daftar Pembayaran')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Pembayaran</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola tagihan dan pembayaran penyewa kos.
            </p>
        </div>

        <a href="{{ route('owner.payments.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + Buat Tagihan
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="p-4 rounded-lg bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-lg bg-red-100 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- DAFTAR PEMBAYARAN --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                            Invoice
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                            Penyewa
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                            Kamar
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                            Periode
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                            Nominal
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                            Status
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-medium text-gray-800">
                                    {{ $payment->invoice_code }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-gray-800">
                                    {{ $payment->tenant->user->name ?? '-' }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $payment->tenant->user->email ?? '-' }}
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                {{ $payment->room->room_number ?? '-' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                {{ \Carbon\Carbon::createFromDate(
                                    $payment->billing_year,
                                    $payment->billing_month,
                                    1
                                )->translatedFormat('F Y') }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-800">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($payment->status === 'paid')
                                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                        Lunas
                                    </span>
                                @elseif($payment->status === 'pending_verification')
                                    <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                        Menunggu Verifikasi
                                    </span>
                                @elseif($payment->status === 'rejected')
                                    <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-700">
                                        Belum Dibayar
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <a href="{{ route('owner.payments.show', $payment) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                Belum ada data pembayaran.
                                <div class="mt-2">
                                    <a href="{{ route('owner.payments.create') }}"
                                       class="text-blue-600 hover:underline">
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
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection