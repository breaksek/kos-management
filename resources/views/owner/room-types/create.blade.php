
@extends('layouts.app')

@section('title', 'Tambah Tipe Kamar')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <a href="{{ route('owner.room-types.index') }}"
           class="text-sm text-blue-600 hover:underline">
            ← Kembali ke Tipe Kamar
        </a>

        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mt-3">
            Tambah Tipe Kamar
        </h1>

        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Masukkan informasi tipe kamar baru.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">

        <form action="{{ route('owner.room-types.store') }}"
              method="POST"
              class="space-y-5">

            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Nama Tipe Kamar
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Standard, Deluxe, VIP"
                       required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white focus:border-blue-500 focus:ring-blue-500">

                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="facilities" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Fasilitas
                </label>

                <textarea id="facilities"
                          name="facilities"
                          rows="5"
                          placeholder="Contoh: AC, WiFi, kamar mandi dalam, lemari"
                          required
                          class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white focus:border-blue-500 focus:ring-blue-500">{{ old('facilities') }}</textarea>

                @error('facilities')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                    Tuliskan fasilitas yang tersedia pada tipe kamar ini.
                </p>
            </div>

            <div>
                <label for="base_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Harga Dasar Kamar (Rp)
                </label>

                <input type="number"
                       id="base_price"
                       name="base_price"
                       value="{{ old('base_price') }}"
                       min="0"
                       step="0.01"
                       placeholder="Contoh: 500000"
                       required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white focus:border-blue-500 focus:ring-blue-500">

                @error('base_price')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 border-t border-gray-200 dark:border-gray-700 pt-5">
                <a href="{{ route('owner.room-types.index') }}"
                   class="rounded-lg border border-gray-300 dark:border-gray-600 px-5 py-2.5 text-center text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                    Simpan Tipe Kamar
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
