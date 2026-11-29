@extends('layouts.app')

@section('title', 'Buat Tagihan')
@section('header', 'Buat Tagihan')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    {{-- FORM --}}
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">
        <form action="{{ route('owner.payments.store') }}"
              method="POST"
              class="space-y-5">
            @csrf

            {{-- PENYEWA --}}
            <div>
                <label for="tenant_id"
                       class="mb-2 block text-sm font-medium text-slate-300">
                    Penyewa <span class="text-red-400">*</span>
                </label>

                <select name="tenant_id"
                        id="tenant_id"
                        required
                        class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">-- Pilih Penyewa --</option>

                    @foreach($tenants as $tenant)
                        <option value="{{ $tenant->id }}" {{ old('tenant_id') == $tenant->id ? 'selected' : '' }}>
                            {{ $tenant->user->name ?? 'Tanpa Nama' }} - Kamar {{ $tenant->room->room_number ?? '-' }}
                        </option>
                    @endforeach
                </select>

                @if($tenants->isEmpty())
                    <p class="mt-2 text-sm text-red-400">
                        Belum ada penyewa aktif yang dapat dibuatkan tagihan.
                    </p>
                @endif

                @error('tenant_id')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- PERIODE TAGIHAN --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="billing_month"
                           class="mb-2 block text-sm font-medium text-slate-300">
                        Bulan Tagihan <span class="text-red-400">*</span>
                    </label>

                    @php
                        $months = [
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember',
                        ];
                    @endphp

                    <select name="billing_month"
                            id="billing_month"
                            required
                            class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="">-- Pilih Bulan --</option>

                        @foreach($months as $number => $month)
                            <option value="{{ $number }}" {{ old('billing_month', now()->month) == $number ? 'selected' : '' }}>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>

                    @error('billing_month')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="billing_year"
                           class="mb-2 block text-sm font-medium text-slate-300">
                        Tahun Tagihan <span class="text-red-400">*</span>
                    </label>

                    <input type="number"
                           name="billing_year"
                           id="billing_year"
                           min="2020"
                           max="2100"
                           value="{{ old('billing_year', now()->year) }}"
                           required
                           class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                    @error('billing_year')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- NOMINAL --}}
            <div>
                <label for="amount"
                       class="mb-2 block text-sm font-medium text-slate-300">
                    Nominal Tagihan (Rp) <span class="text-red-400">*</span>
                </label>

                <input type="number"
                       name="amount"
                       id="amount"
                       min="1"
                       step="1"
                       value="{{ old('amount') }}"
                       placeholder="Contoh: 500000"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                <p class="mt-1.5 text-xs text-slate-400">
                    Masukkan nominal tagihan sesuai harga kamar atau kesepakatan.
                </p>

                @error('amount')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- CATATAN --}}
            <div>
                <label for="notes"
                       class="mb-2 block text-sm font-medium text-slate-300">
                    Catatan
                </label>

                <textarea name="notes"
                          id="notes"
                          rows="4"
                          placeholder="Catatan tambahan untuk tagihan..."
                          class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('notes') }}</textarea>

                @error('notes')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- BUTTON --}}
            <div class="flex flex-col justify-end gap-3 border-t border-slate-800 pt-4 sm:flex-row">
                <a href="{{ route('owner.payments.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-800/60 px-5 py-2.5 text-center text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
                    Batal
                </a>

                <button type="submit"
                        @disabled($tenants->isEmpty())
                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500 disabled:cursor-not-allowed disabled:opacity-50">
                    Simpan Tagihan
                </button>
            </div>

        </form>
    </div>

</div>
@endsection