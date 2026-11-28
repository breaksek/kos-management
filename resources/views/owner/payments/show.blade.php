@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <a href="{{ route('owner.payments.index') }}"
           class="text-sm text-blue-600 hover:underline">
            &larr; Kembali ke Pembayaran
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Detail Pembayaran
        </h1>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-lg bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-lg bg-red-100 text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-5">

        <div class="flex flex-col sm:flex-row sm:justify-between gap-3">
            <div>
                <p class="text-sm text-gray-500">Kode Invoice</p>
                <h2 class="text-xl font-bold text-gray-800">
                    {{ $payment->invoice_code }}
                </h2>
            </div>

            <div>
                @if($payment->status === 'paid')
                    <span class="px-3 py-2 rounded-full bg-green-100 text-green-700 text-sm">
                        Lunas
                    </span>
                @elseif($payment->status === 'pending_verification')
                    <span class="px-3 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm">
                        Menunggu Verifikasi
                    </span>
                @elseif($payment->status === 'rejected')
                    <span class="px-3 py-2 rounded-full bg-red-100 text-red-700 text-sm">
                        Ditolak
                    </span>
                @else
                    <span class="px-3 py-2 rounded-full bg-gray-100 text-gray-700 text-sm">
                        Belum Dibayar
                    </span>
                @endif
            </div>
        </div>

        <hr>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <p class="text-sm text-gray-500">Nama Penyewa</p>
                <p class="font-medium text-gray-800">
                    {{ $payment->tenant->user->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium text-gray-800">
                    {{ $payment->tenant->user->email ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Nomor Kamar</p>
                <p class="font-medium text-gray-800">
                    {{ $payment->room->room_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Periode Tagihan</p>
                <p class="font-medium text-gray-800">
                    {{ \Carbon\Carbon::createFromDate(
                        $payment->billing_year,
                        $payment->billing_month,
                        1
                    )->translatedFormat('F Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Nominal</p>
                <p class="text-xl font-bold text-blue-700">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Waktu Verifikasi</p>
                <p class="font-medium text-gray-800">
                    {{ $payment->verified_at?->format('d-m-Y H:i') ?? '-' }}
                </p>
            </div>
        </div>

        <div>
            <p class="text-sm text-gray-500 mb-1">Catatan</p>
            <p class="text-gray-800 whitespace-pre-line">
                {{ $payment->notes ?: 'Tidak ada catatan.' }}
            </p>
        </div>

        <hr>

        <div>
            <h3 class="font-semibold text-gray-800 mb-3">
                Bukti Pembayaran
            </h3>

            @if($payment->payment_proof)
                <a href="{{ asset('storage/' . $payment->payment_proof) }}"
                   target="_blank"
                   class="text-blue-600 hover:underline">
                    Lihat / Unduh Bukti Pembayaran
                </a>
            @else
                <p class="text-gray-500">Belum ada bukti pembayaran.</p>
            @endif
        </div>

        {{-- VERIFIKASI --}}
        @if($payment->status === 'pending_verification')
            <hr>

            <div>
                <h3 class="font-semibold text-gray-800 mb-3">
                    Verifikasi Pembayaran
                </h3>

                <form action="{{ route('owner.payments.verify', $payment) }}"
                      method="POST"
                      class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="verification_notes"
                               class="block text-sm font-medium text-gray-700 mb-2">
                            Catatan Verifikasi
                        </label>

                        <textarea name="notes"
                                  id="verification_notes"
                                  rows="3"
                                  class="w-full rounded-lg border-gray-300"
                                  placeholder="Catatan jika pembayaran ditolak...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="submit"
                                name="status"
                                value="paid"
                                class="px-5 py-2.5 rounded-lg bg-green-600 text-white hover:bg-green-700"
                                onclick="return confirm('Terima dan verifikasi pembayaran ini?')">
                            Terima Pembayaran
                        </button>

                        <button type="submit"
                                name="status"
                                value="rejected"
                                class="px-5 py-2.5 rounded-lg bg-red-600 text-white hover:bg-red-700"
                                onclick="return confirm('Tolak pembayaran ini?')">
                            Tolak Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        @endif

        {{-- AKSI TAGIHAN --}}
        @if(in_array($payment->status, ['unpaid', 'rejected'], true))
            <hr>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('owner.payments.edit', $payment) }}"
                   class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    Edit Tagihan
                </a>

                @if(!$payment->payment_proof)
                    <form action="{{ route('owner.payments.destroy', $payment) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus tagihan ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                            Hapus Tagihan
                        </button>
                    </form>
                @endif
            </div>
        @endif

    </div>
</div>
@endsection