
@extends('layouts.app')

@section('title', 'Detail Tagihan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                Detail Tagihan
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Informasi lengkap pembayaran kos.
            </p>
        </div>

        <a href="{{ route('tenant.payments.index') }}"
           class="text-sm font-medium text-blue-600 hover:underline">
            Kembali ke Tagihan
        </a>
    </div>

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

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Kode Invoice</p>
                <h2 class="text-xl font-bold text-gray-800 dark:text-white mt-1">
                    {{ $payment->invoice_code }}
                </h2>
            </div>

            <span class="inline-flex w-fit rounded-full px-4 py-2 text-sm font-medium {{ $statusColors[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">
                {{ $statusLabels[$payment->status] ?? ucfirst($payment->status) }}
            </span>
        </div>

        <div class="border-t border-gray-200 dark:border-gray-700 my-5"></div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Nomor Kamar</p>
                <p class="font-semibold text-gray-800 dark:text-white mt-1">
                    {{ $payment->room->room_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Periode Tagihan</p>
                <p class="font-semibold text-gray-800 dark:text-white mt-1">
                    {{ $payment->billing_month }}/{{ $payment->billing_year }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal Dibuat</p>
                <p class="font-semibold text-gray-800 dark:text-white mt-1">
                    {{ $payment->created_at?->format('d M Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah Tagihan</p>
                <p class="text-xl font-bold text-blue-600 mt-1">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </p>
            </div>

        </div>

        @if($payment->notes)
            <div class="mt-5 border-t border-gray-200 dark:border-gray-700 pt-4">
                <p class="text-sm text-gray-500 dark:text-gray-400">Catatan</p>
                <p class="text-gray-800 dark:text-white mt-1">
                    {{ $payment->notes }}
                </p>
            </div>
        @endif

    </div>

    @if($payment->payment_proof)
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">
            <h2 class="font-semibold text-gray-800 dark:text-white mb-4">
                Bukti Pembayaran
            </h2>

            <a href="{{ asset('storage/' . $payment->payment_proof) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Lihat Bukti Pembayaran
            </a>
        </div>
    @endif

    @if(in_array($payment->status, ['unpaid', 'rejected']))
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">

            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                Upload Bukti Pembayaran
            </h2>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 mb-5">
                Unggah bukti transfer untuk pembayaran tagihan ini.
            </p>

            @if($payment->status === 'rejected')
                <div class="rounded-lg bg-orange-50 border border-orange-200 p-4 text-sm text-orange-700 mb-5">
                    Bukti pembayaran sebelumnya ditolak. Silakan unggah bukti yang benar.
                </div>
            @endif

            <form action="{{ route('tenant.payments.proof', $payment->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-4">

                @csrf

                <div>
                    <label for="payment_proof"
                           class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih File Bukti Pembayaran
                    </label>

                    <input type="file"
                           id="payment_proof"
                           name="payment_proof"
                           accept=".jpg,.jpeg,.png,.pdf"
                           required
                           class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white p-2.5">

                    @error('payment_proof')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                        Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
                    </p>
                </div>

                <button type="submit"
                        class="w-full sm:w-auto rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                    Kirim Bukti Pembayaran
                </button>

            </form>
        </div>

    @elseif($payment->status === 'pending_verification')
        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-5">
            <h2 class="font-semibold text-yellow-800">
                Menunggu Verifikasi
            </h2>
            <p class="text-sm text-yellow-700 mt-1">
                Bukti pembayaran telah dikirim dan sedang menunggu pemeriksaan pemilik kos.
            </p>
        </div>

    @elseif($payment->status === 'paid')
        <div class="rounded-xl border border-green-200 bg-green-50 p-5">
            <h2 class="font-semibold text-green-800">
                Pembayaran Berhasil
            </h2>
            <p class="text-sm text-green-700 mt-1">
                Tagihan ini sudah dinyatakan lunas.
            </p>
        </div>
    @endif

</div>
@endsection
