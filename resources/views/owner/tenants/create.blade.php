@extends('layouts.app')

@section('title', 'Tambah Penyewa')
@section('header', 'Tambah Penyewa')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">

        <form action="{{ route('owner.tenants.store') }}"
              method="POST"
              class="space-y-6">

            @csrf

            {{-- INFORMASI AKUN --}}
            <div>
                <h2 class="font-semibold text-white">
                    Informasi Akun Penyewa
                </h2>
                <p class="mt-1 text-xs text-slate-400">
                    Informasi untuk login ke aplikasi.
                </p>
            </div>

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-300">
                    Nama Lengkap <span class="text-red-400">*</span>
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('name')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-300">
                    Email <span class="text-red-400">*</span>
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('email')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-slate-300">
                        Password <span class="text-red-400">*</span>
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="Minimal 4 karakter"
                           class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                    @error('password')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-300">
                        Konfirmasi Password <span class="text-red-400">*</span>
                    </label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           placeholder="Ulangi password"
                           class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>

            </div>

            <div class="border-t border-slate-800"></div>

            {{-- INFORMASI PENYEWA --}}
            <div>
                <h2 class="font-semibold text-white">
                    Informasi Data Penyewa
                </h2>
                <p class="mt-1 text-xs text-slate-400">
                    Masukkan informasi identitas dan kontak penyewa.
                </p>
            </div>

            <div>
                <label for="ktp_number" class="mb-2 block text-sm font-medium text-slate-300">
                    Nomor KTP <span class="text-red-400">*</span>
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
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('ktp_number')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="emergency_contact" class="mb-2 block text-sm font-medium text-slate-300">
                    Kontak <span class="text-red-400">*</span>
                </label>

                <input type="text"
                       id="emergency_contact"
                       name="emergency_contact"
                       value="{{ old('emergency_contact') }}"
                       placeholder="Nomor telepon"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('emergency_contact')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="start_date" class="mb-2 block text-sm font-medium text-slate-300">
                    Tanggal Mulai Menyewa <span class="text-red-400">*</span>
                </label>

                <input type="date"
                       id="start_date"
                       name="start_date"
                       value="{{ old('start_date') }}"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white [color-scheme:dark] transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('start_date')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-slate-800"></div>

            {{-- PILIH KAMAR --}}
            <div>
                <h2 class="font-semibold text-white">
                    Penempatan Kamar
                </h2>
                <p class="mt-1 text-xs text-slate-400">
                    Hanya kamar dengan status tersedia yang ditampilkan.
                </p>
            </div>

            <div>
                <label for="room_id" class="mb-2 block text-sm font-medium text-slate-300">
                    Pilih Kamar <span class="text-red-400">*</span>
                </label>

                <select id="room_id"
                        name="room_id"
                        required
                        class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                    <option value="">-- Pilih Kamar Tersedia --</option>

                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                            {{ $room->room_number }} - {{ $room->roomType->name ?? 'Tanpa Tipe' }} - Rp {{ number_format($room->price, 0, ',', '.') }}
                        </option>
                    @endforeach

                </select>

                @error('room_id')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror

                @if($rooms->isEmpty())
                    <p class="mt-2 text-sm text-amber-400">
                        Belum ada kamar tersedia. Tambahkan atau ubah status kamar terlebih dahulu.
                    </p>
                @endif
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-800 pt-5 sm:flex-row">

                <a href="{{ route('owner.tenants.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-800/60 px-5 py-2.5 text-center text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
                    Batal
                </a>

                <button type="submit"
                        @disabled($rooms->isEmpty())
                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500 disabled:cursor-not-allowed disabled:opacity-50">
                    Simpan Penyewa
                </button>

            </div>

        </form>
    </div>
</div>
@endsection