@extends('layouts.app')

@section('title', 'Detail Tagihan')
@section('header', 'Detail Tagihan')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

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

    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-slate-400">Kode Invoice</p>
                <h2 class="mt-1 text-xl font-bold text-white">
                    {{ $payment->invoice_code }}
                </h2>
            </div>

            <span class="inline-flex w-fit rounded-full px-3.5 py-1.5 text-sm font-medium {{ $statusColors[$payment->status] ?? 'bg-slate-800 text-slate-300' }}">
                {{ $statusLabels[$payment->status] ?? ucfirst($payment->status) }}
            </span>
        </div>

        <div class="my-5 border-t border-slate-800"></div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm text-slate-400">Nomor Kamar</p>
                <p class="mt-1 font-semibold text-white">
                    {{ $payment->room->room_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Periode Tagihan</p>
                <p class="mt-1 font-semibold text-white">
                    {{ str_pad($payment->billing_month, 2, '0', STR_PAD_LEFT) }}/{{ $payment->billing_year }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Tanggal Dibuat</p>
                <p class="mt-1 font-semibold text-white">
                    {{ $payment->created_at?->format('d M Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Jumlah Tagihan</p>
                <p class="mt-1 text-xl font-bold text-blue-400">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </p>
            </div>

        </div>

        @if($payment->notes)
            <div class="mt-5 border-t border-slate-800 pt-4">
                <p class="mb-1.5 text-sm text-slate-400">Catatan</p>
                <div class="rounded-xl border border-slate-800 bg-slate-800/40 p-4 text-sm text-slate-200">
                    {{ $payment->notes }}
                </div>
            </div>
        @endif

    </div>

    @if($payment->payment_proof)
        <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">
            <h2 class="mb-4 font-semibold text-white">
                Bukti Pembayaran
            </h2>

            <a href="{{ asset('storage/' . $payment->payment_proof) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center gap-2 rounded-xl border border-blue-500/30 bg-blue-500/10 px-4 py-2.5 text-sm font-medium text-blue-400 transition hover:bg-blue-500/20 hover:text-blue-300">
                Lihat Bukti Pembayaran ↗
            </a>
        </div>
    @endif

    @if(in_array($payment->status, ['unpaid', 'rejected']))
        <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">

            <h2 class="text-lg font-semibold text-white">
                Upload Bukti Pembayaran
            </h2>

            <p class="mt-1 mb-5 text-sm text-slate-400">
                Unggah bukti transfer untuk pembayaran tagihan ini.
            </p>

            @if($payment->status === 'rejected')
                <div class="mb-5 rounded-xl border border-orange-500/30 bg-orange-500/10 p-4 text-sm text-orange-300">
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
                           class="mb-2 block text-sm font-medium text-slate-300">
                        Pilih File Bukti Pembayaran <span class="text-red-400">*</span>
                    </label>

                    <input type="file"
                           id="payment_proof"
                           name="payment_proof"
                           accept=".jpg,.jpeg,.png,.pdf"
                           required
                           class="block w-full rounded-xl border border-slate-700 bg-slate-800/80 px-3 py-2 text-sm text-slate-300 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-blue-500">

                    @error('payment_proof')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror

                    <p class="mt-2 text-xs text-slate-400">
                        Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
                    </p>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500 sm:w-auto">
                    Kirim Bukti Pembayaran
                </button>
                
                <a href="{{ route('tenant.payments.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-800/60 px-5 py-2.5 text-center text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
                    Kembali
                </a>

            </form>
        </div>

    @elseif($payment->status === 'pending_verification')
        <div class="rounded-xl border border-yellow-500/30 bg-yellow-500/10 p-5">
            <h2 class="font-semibold text-yellow-200">
                Menunggu Verifikasi
            </h2>
            <p class="mt-1 text-sm text-yellow-300/90">
                Bukti pembayaran telah dikirim dan sedang menunggu pemeriksaan pemilik kos.
            </p>
        </div>
        <a href="{{ route('tenant.payments.index') }}" class="rounded-xl border border-slate-700 bg-slate-800/60 px-5 py-2.5 text-center text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
            Kembali
        </a>

    @elseif($payment->status === 'paid')
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-5">
            <h2 class="font-semibold text-emerald-200">
                Pembayaran Berhasil
            </h2>
            <p class="mt-1 text-sm text-emerald-300/90">
                Tagihan ini sudah dinyatakan lunas.
            </p>
        </div>
    @endif

</div>
@endsection