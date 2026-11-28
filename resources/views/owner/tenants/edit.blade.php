
@extends('layouts.app')

@section('title', 'Edit Penyewa')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <a href="{{ route('owner.tenants.index') }}"
           class="text-sm text-blue-600 hover:underline">
            ← Kembali ke Daftar Penyewa
        </a>

        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mt-3">
            Edit Data Penyewa
        </h1>

        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Perbarui informasi {{ $tenant->user->name ?? 'penyewa' }}.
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

        <form action="{{ route('owner.tenants.update', $tenant->id) }}"
              method="POST"
              class="space-y-6">

            @csrf
            @method('PUT')

            {{-- INFORMASI AKUN --}}
            <div>
                <h2 class="font-semibold text-gray-800 dark:text-white">
                    Informasi Akun
                </h2>
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Nama Lengkap
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $tenant->user->name ?? '') }}"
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
                       value="{{ old('email', $tenant->user->email ?? '') }}"
                       required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                @error('email')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700"></div>

            {{-- INFORMASI PENYEWA --}}
            <div>
                <h2 class="font-semibold text-gray-800 dark:text-white">
                    Informasi Data Penyewa
                </h2>
            </div>

            <div>
                <label for="ktp_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Nomor KTP
                </label>

                <input type="text"
                       id="ktp_number"
                       name="ktp_number"
                       value="{{ old('ktp_number', $tenant->ktp_number) }}"
                       inputmode="numeric"
                       maxlength="16"
                       minlength="16"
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
                       value="{{ old('emergency_contact', $tenant->emergency_contact) }}"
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
                       value="{{ old('start_date', \Carbon\Carbon::parse($tenant->start_date)->format('Y-m-d')) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                @error('start_date')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700"></div>

            {{-- KAMAR --}}
            <div>
                <h2 class="font-semibold text-gray-800 dark:text-white">
                    Penempatan Kamar
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Pilih kamar tersedia atau pertahankan kamar saat ini.
                </p>
            </div>

            <div>
                <label for="room_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Kamar
                </label>

                <select id="room_id"
                        name="room_id"
                        required
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}"
                            {{ old('room_id', $tenant->room_id) == $room->id ? 'selected' : '' }}>
                            {{ $room->room_number }}
                            - {{ $room->roomType->name ?? 'Tanpa Tipe' }}
                            - Rp {{ number_format($room->price, 0, ',', '.') }}
                            {{ $room->id == $tenant->room_id ? '(Kamar Saat Ini)' : '' }}
                        </option>
                    @endforeach

                </select>

                @error('room_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- STATUS --}}
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Status Penyewa
                </label>

                <select id="status"
                        name="status"
                        required
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                    <option value="active"
                        {{ old('status', $tenant->status) === 'active' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="inactive"
                        {{ old('status', $tenant->status) === 'inactive' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>

                </select>

                @error('status')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                    Penyewa tidak aktif tidak lagi menempati kamar.
                </p>
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 border-t border-gray-200 dark:border-gray-700 pt-5">

                <a href="{{ route('owner.tenants.index') }}"
                   class="rounded-lg border border-gray-300 dark:border-gray-600 px-5 py-2.5 text-center text-sm font-medium text-gray-700 dark:text-gray-300">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
