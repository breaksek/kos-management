
@extends('layouts.app')

@section('title', 'Tambah Penyewa')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <a href="{{ route('owner.tenants.index') }}"
           class="text-sm text-blue-600 hover:underline">
            ← Kembali ke Daftar Penyewa
        </a>

        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mt-3">
            Tambah Penyewa
        </h1>

        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Daftarkan penyewa baru dan tentukan kamar yang akan ditempati.
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold mb-2">Terdapat kesalahan pada pengisian:</p>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">

        <form action="{{ route('owner.tenants.store') }}"
              method="POST"
              class="space-y-6">

            @csrf

            {{-- INFORMASI AKUN --}}
            <div>
                <h2 class="font-semibold text-gray-800 dark:text-white">
                    Informasi Akun Penyewa
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Informasi untuk login ke aplikasi.
                </p>
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Nama Lengkap
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Email
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                @error('email')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Password
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="Minimal 4 karakter"
                           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Konfirmasi Password
                    </label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           placeholder="Ulangi password"
                           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">
                </div>

            </div>

            <div class="border-t border-gray-200 dark:border-gray-700"></div>

            {{-- INFORMASI PENYEWA --}}
            <div>
                <h2 class="font-semibold text-gray-800 dark:text-white">
                    Informasi Data Penyewa
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Masukkan informasi identitas dan kontak penyewa.
                </p>
            </div>

            <div>
                <label for="ktp_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Nomor KTP
                </label>

                <input type="text"
                       id="ktp_number"
                       name="ktp_number"
                       value="{{ old('ktp_number') }}"
                       inputmode="numeric"
                       maxlength="16"
                       minlength="16"
                       placeholder="16 digit nomor KTP"
                       required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                @error('ktp_number')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="emergency_contact" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Kontak Darurat
                </label>

                <input type="text"
                       id="emergency_contact"
                       name="emergency_contact"
                       value="{{ old('emergency_contact') }}"
                       placeholder="Nomor telepon kontak darurat"
                       required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                @error('emergency_contact')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Tanggal Mulai Menyewa
                </label>

                <input type="date"
                       id="start_date"
                       name="start_date"
                       value="{{ old('start_date') }}"
                       required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                @error('start_date')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700"></div>

            {{-- PILIH KAMAR --}}
            <div>
                <h2 class="font-semibold text-gray-800 dark:text-white">
                    Penempatan Kamar
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Hanya kamar dengan status tersedia yang ditampilkan.
                </p>
            </div>

            <div>
                <label for="room_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Pilih Kamar
                </label>

                <select id="room_id"
                        name="room_id"
                        required
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                    <option value="">-- Pilih Kamar Tersedia --</option>

                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}"
                            {{ old('room_id') == $room->id ? 'selected' : '' }}>
                            {{ $room->room_number }}
                            - {{ $room->roomType->name ?? 'Tanpa Tipe' }}
                            - Rp {{ number_format($room->price, 0, ',', '.') }}
                        </option>
                    @endforeach

                </select>

                @error('room_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                @if($rooms->isEmpty())
                    <p class="text-sm text-orange-600 mt-2">
                        Belum ada kamar tersedia. Tambahkan atau ubah status kamar terlebih dahulu.
                    </p>
                @endif
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 border-t border-gray-200 dark:border-gray-700 pt-5">

                <a href="{{ route('owner.tenants.index') }}"
                   class="rounded-lg border border-gray-300 dark:border-gray-600 px-5 py-2.5 text-center text-sm font-medium text-gray-700 dark:text-gray-300">
                    Batal
                </a>

                <button type="submit"
                        @disabled($rooms->isEmpty())
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                    Simpan Penyewa
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
