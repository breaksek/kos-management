@extends('layouts.app')

@section('title', 'Edit Tagihan')
@section('header', 'Edit Tagihan')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <p class="mt-1 text-sm text-slate-400">
            {{ $payment->invoice_code }}
        </p>
    </div>

    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">

        <div class="mb-6 grid grid-cols-1 gap-4 rounded-xl border border-slate-800 bg-slate-800/40 p-4 sm:grid-cols-2">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Penyewa</p>
                <p class="mt-1 font-semibold text-white">
                    {{ $payment->tenant->user->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Periode</p>
                <p class="mt-1 font-semibold text-white">
                    {{ \Carbon\Carbon::createFromDate(
                        $payment->billing_year,
                        $payment->billing_month,
                        1
                    )->translatedFormat('F Y') }}
                </p>
            </div>
        </div>

        <form action="{{ route('owner.payments.update', $payment) }}"
              method="POST"
              class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="amount"
                       class="mb-2 block text-sm font-medium text-slate-300">
                    Nominal Tagihan (Rp)
                </label>

                <input type="number"
                       name="amount"
                       id="amount"
                       min="1"
                       value="{{ old('amount', $payment->amount) }}"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('amount')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes"
                       class="mb-2 block text-sm font-medium text-slate-300">
                    Catatan
                </label>

                <textarea name="notes"
                          id="notes"
                          rows="4"
                          class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('notes', $payment->notes) }}</textarea>

                @error('notes')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col justify-end gap-3 border-t border-slate-800 pt-4 sm:flex-row">
                <a href="{{ route('owner.payments.show', $payment) }}"
                   class="rounded-xl border border-slate-700 bg-slate-800/60 px-5 py-2.5 text-center text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection