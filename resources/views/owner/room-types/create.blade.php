@extends('layouts.app')

@section('title', 'Tambah Tipe Kamar')
@section('header', 'Tambah Tipe Kamar')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">

        <form action="{{ route('owner.room-types.store') }}"
              method="POST"
              class="space-y-5">

            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-300">
                    Nama Tipe Kamar <span class="text-red-400">*</span>
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Standard, Deluxe, VIP"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('name')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="facilities" class="mb-2 block text-sm font-medium text-slate-300">
                    Fasilitas <span class="text-red-400">*</span>
                </label>

                <textarea id="facilities"
                          name="facilities"
                          rows="5"
                          placeholder="Contoh: AC, WiFi, kamar mandi dalam, lemari"
                          required
                          class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('facilities') }}</textarea>

                @error('facilities')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-xs text-slate-400">
                    Tuliskan fasilitas yang tersedia pada tipe kamar ini.
                </p>
            </div>

            <div>
                <label for="base_price" class="mb-2 block text-sm font-medium text-slate-300">
                    Harga Dasar Kamar (Rp) <span class="text-red-400">*</span>
                </label>

                <input type="number"
                       id="base_price"
                       name="base_price"
                       value="{{ old('base_price') }}"
                       min="0"
                       step="0.01"
                       placeholder="Contoh: 500000"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('base_price')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-800 pt-5 sm:flex-row">
                <a href="{{ route('owner.room-types.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-800/60 px-5 py-2.5 text-center text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">
                    Simpan Tipe Kamar
                </button>
            </div>

        </form>
    </div>
</div>
@endsection