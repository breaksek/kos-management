
@extends('layouts.app')

@section('title', 'Buat Tagihan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div>
        <a href="{{ route('owner.payments.index') }}"
           class="text-sm text-blue-600 hover:underline">
            &larr; Kembali ke Pembayaran
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Buat Tagihan Baru
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Buat tagihan pembayaran untuk penyewa aktif.
        </p>
    </div>

    {{-- ERROR VALIDASI --}}
    @if($errors->any())
        <div class="p-4 rounded-lg bg-red-100 text-red-700">
            <p class="font-semibold mb-2">Terdapat kesalahan:</p>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form action="{{ route('owner.payments.store') }}"
              method="POST"
              class="space-y-5">
            @csrf

            {{-- PENYEWA --}}
            <div>
                <label for="tenant_id"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Penyewa <span class="text-red-500">*</span>
                </label>

                <select name="tenant_id"
                        id="tenant_id"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Pilih Penyewa --</option>

                    @foreach($tenants as $tenant)
                        <option value="{{ $tenant->id }}"
                            {{ old('tenant_id') == $tenant->id ? 'selected' : '' }}>
                            {{ $tenant->user->name ?? 'Tanpa Nama' }}
                            - Kamar {{ $tenant->room->room_number ?? '-' }}
                        </option>
                    @endforeach
                </select>

                @if($tenants->isEmpty())
                    <p class="text-sm text-red-600 mt-2">
                        Belum ada penyewa aktif yang dapat dibuatkan tagihan.
                    </p>
                @endif

                @error('tenant_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- PERIODE TAGIHAN --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="billing_month"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Bulan Tagihan <span class="text-red-500">*</span>
                    </label>

                    <select name="billing_month"
                            id="billing_month"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Pilih Bulan --</option>

                        @foreach([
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
                            12 => 'Desember'
                        ] as $number => $month)
                            <option value="{{ $number }}"
                                {{ old('billing_month', now()->month) == $number ? 'selected' : '' }}>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>

                    @error('billing_month')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="billing_year"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Tahun Tagihan <span class="text-red-500">*</span>
                    </label>

                    <input type="number"
                           name="billing_year"
                           id="billing_year"
                           min="2020"
                           max="2100"
                           value="{{ old('billing_year', now()->year) }}"
                           required
                           class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                    @error('billing_year')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- NOMINAL --}}
            <div>
                <label for="amount"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Nominal Tagihan (Rp) <span class="text-red-500">*</span>
                </label>

                <input type="number"
                       name="amount"
                       id="amount"
                       min="1"
                       step="1"
                       value="{{ old('amount') }}"
                       placeholder="Contoh: 500000"
                       required
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                <p class="text-xs text-gray-500 mt-1">
                    Masukkan nominal tagihan sesuai harga kamar atau kesepakatan.
                </p>

                @error('amount')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- CATATAN --}}
            <div>
                <label for="notes"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan
                </label>

                <textarea name="notes"
                          id="notes"
                          rows="4"
                          placeholder="Catatan tambahan untuk tagihan..."
                          class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">{{ old('notes') }}</textarea>

                @error('notes')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- BUTTON --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t">
                <a href="{{ route('owner.payments.index') }}"
                   class="px-5 py-2.5 text-center rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        @disabled($tenants->isEmpty())
                        class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                    Simpan Tagihan
                </button>
            </div>

        </form>
    </div>

</div>
@endsection