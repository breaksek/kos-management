@extends('layouts.app')

@section('title', 'Detail Pembayaran')
@section('header', 'Detail Pembayaran')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    <div>
        <a href="{{ route('owner.payments.index') }}"
           class="inline-flex items-center gap-1 text-sm font-medium text-blue-400 transition hover:text-blue-300">
            &larr; Kembali ke Pembayaran
        </a>
    </div>

    <div class="space-y-6 rounded-xl border border-slate-800 bg-slate-900 p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-slate-400">Kode Invoice</p>
                <h2 class="mt-0.5 text-xl font-bold text-white">
                    {{ $payment->invoice_code }}
                </h2>
            </div>

            <div>
                @if($payment->status === 'paid')
                    <span class="inline-flex rounded-full bg-emerald-500/10 px-3.5 py-1.5 text-sm font-medium text-emerald-400 ring-1 ring-inset ring-emerald-500/30">
                        Lunas
                    </span>
                @elseif($payment->status === 'pending_verification')
                    <span class="inline-flex rounded-full bg-yellow-500/10 px-3.5 py-1.5 text-sm font-medium text-yellow-300 ring-1 ring-inset ring-yellow-500/30">
                        Menunggu Verifikasi
                    </span>
                @elseif($payment->status === 'rejected')
                    <span class="inline-flex rounded-full bg-red-500/10 px-3.5 py-1.5 text-sm font-medium text-red-400 ring-1 ring-inset ring-red-500/30">
                        Ditolak
                    </span>
                @else
                    <span class="inline-flex rounded-full bg-slate-800 px-3.5 py-1.5 text-sm font-medium text-slate-300 ring-1 ring-inset ring-slate-700">
                        Belum Dibayar
                    </span>
                @endif
            </div>
        </div>

        <hr class="border-slate-800">

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <p class="text-sm text-slate-400">Nama Penyewa</p>
                <p class="mt-1 font-medium text-white">
                    {{ $payment->tenant->user->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Email</p>
                <p class="mt-1 font-medium text-white">
                    {{ $payment->tenant->user->email ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Nomor Kamar</p>
                <p class="mt-1 font-medium text-white">
                    {{ $payment->room->room_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Periode Tagihan</p>
                <p class="mt-1 font-medium text-white">
                    {{ \Carbon\Carbon::createFromDate(
                        $payment->billing_year,
                        $payment->billing_month,
                        1
                    )->translatedFormat('F Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Nominal</p>
                <p class="mt-1 text-xl font-bold text-blue-400">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Waktu Verifikasi</p>
                <p class="mt-1 font-medium text-white">
                    {{ $payment->verified_at?->format('d-m-Y H:i') ?? '-' }}
                </p>
            </div>
        </div>

        <div>
            <p class="mb-1.5 text-sm text-slate-400">Catatan</p>
            <div class="rounded-xl border border-slate-800 bg-slate-800/40 p-4 text-sm text-slate-200 whitespace-pre-line">
                {{ $payment->notes ?: 'Tidak ada catatan.' }}
            </div>
        </div>

        <hr class="border-slate-800">

        <div>
            <h3 class="mb-3 font-semibold text-white">
                Bukti Pembayaran
            </h3>

            @if($payment->payment_proof)
                <a href="{{ asset('storage/' . $payment->payment_proof) }}"
                   target="_blank"
                   class="inline-flex items-center gap-2 rounded-xl border border-blue-500/30 bg-blue-500/10 px-4 py-2.5 text-sm font-medium text-blue-400 transition hover:bg-blue-500/20 hover:text-blue-300">
                    Lihat / Unduh Bukti Pembayaran &nearr;
                </a>
            @else
                <p class="text-sm text-slate-400">Belum ada bukti pembayaran.</p>
            @endif
        </div>

        {{-- VERIFIKASI --}}
        @if($payment->status === 'pending_verification')
            <hr class="border-slate-800">

            <div>
                <h3 class="mb-3 font-semibold text-white">
                    Verifikasi Pembayaran
                </h3>

                <form action="{{ route('owner.payments.verify', $payment) }}"
                      method="POST"
                      class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="verification_notes"
                               class="mb-2 block text-sm font-medium text-slate-300">
                            Catatan Verifikasi
                        </label>

                        <textarea name="notes"
                                  id="verification_notes"
                                  rows="3"
                                  class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                                  placeholder="Catatan jika pembayaran ditolak...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <button type="submit"
                                name="status"
                                value="paid"
                                class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-900/30 transition hover:bg-emerald-500"
                                onclick="return confirm('Terima dan verifikasi pembayaran ini?')">
                            Terima Pembayaran
                        </button>

                        <button type="submit"
                                name="status"
                                value="rejected"
                                class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-red-900/30 transition hover:bg-red-500"
                                onclick="return confirm('Tolak pembayaran ini?')">
                            Tolak Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        @endif

        {{-- AKSI TAGIHAN --}}
        @if(in_array($payment->status, ['unpaid', 'rejected'], true))
            <hr class="border-slate-800">

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('owner.payments.edit', $payment) }}"
                   class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">
                    Edit Tagihan
                </a>

                @if(!$payment->payment_proof)
                    <form action="{{ route('owner.payments.destroy', $payment) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus tagihan ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-red-900/30 transition hover:bg-red-500">
                            Hapus Tagihan
                        </button>
                    </form>
                @endif
            </div>
        @endif

    </div>
</div>
@endsection