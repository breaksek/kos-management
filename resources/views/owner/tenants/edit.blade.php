@extends('layouts.app')

@section('title', 'Edit Penyewa')
@section('header', 'Edit Penyewa')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <p class="mt-1 text-sm text-slate-400">
            Perbarui informasi {{ $tenant->user->name ?? 'penyewa' }}.
        </p>
    </div>

    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">

        <form action="{{ route('owner.tenants.update', $tenant->id) }}"
              method="POST"
              class="space-y-6">

            @csrf
            @method('PUT')

            {{-- INFORMASI AKUN --}}
            <div>
                <h2 class="font-semibold text-white">
                    Informasi Akun
                </h2>
            </div>

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-300">
                    Nama Lengkap <span class="text-red-400">*</span>
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $tenant->user->name ?? '') }}"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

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
                       value="{{ old('email', $tenant->user->email ?? '') }}"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('email')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-slate-800"></div>

            {{-- INFORMASI PENYEWA --}}
            <div>
                <h2 class="font-semibold text-white">
                    Informasi Data Penyewa
                </h2>
            </div>

            <div>
                <label for="ktp_number" class="mb-2 block text-sm font-medium text-slate-300">
                    Nomor KTP <span class="text-red-400">*</span>
                </label>

                <input type="text"
                       id="ktp_number"
                       name="ktp_number"
                       value="{{ old('ktp_number', $tenant->ktp_number) }}"
                       inputmode="numeric"
                       maxlength="16"
                       minlength="16"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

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
                       value="{{ old('emergency_contact', $tenant->emergency_contact) }}"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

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
                       value="{{ old('start_date', \Carbon\Carbon::parse($tenant->start_date)->format('Y-m-d')) }}"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white [color-scheme:dark] transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('start_date')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-slate-800"></div>

            {{-- KAMAR --}}
            <div>
                <h2 class="font-semibold text-white">
                    Penempatan Kamar
                </h2>
                <p class="mt-1 text-xs text-slate-400">
                    Pilih kamar tersedia atau pertahankan kamar saat ini.
                </p>
            </div>

            <div>
                <label for="room_id" class="mb-2 block text-sm font-medium text-slate-300">
                    Kamar <span class="text-red-400">*</span>
                </label>

                <select id="room_id"
                        name="room_id"
                        required
                        class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id', $tenant->room_id) == $room->id ? 'selected' : '' }}>
                            {{ $room->room_number }} - {{ $room->roomType->name ?? 'Tanpa Tipe' }} - Rp {{ number_format($room->price, 0, ',', '.') }} {{ $room->id == $tenant->room_id ? '(Kamar Saat Ini)' : '' }}
                        </option>
                    @endforeach

                </select>

                @error('room_id')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- STATUS --}}
            <div>
                <label for="status" class="mb-2 block text-sm font-medium text-slate-300">
                    Status Penyewa <span class="text-red-400">*</span>
                </label>

                <select id="status"
                        name="status"
                        required
                        class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                    <option value="active" {{ old('status', $tenant->status) === 'active' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="inactive" {{ old('status', $tenant->status) === 'inactive' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>

                </select>

                @error('status')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-xs text-slate-400">
                    Penyewa tidak aktif tidak lagi menempati kamar.
                </p>
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-800 pt-5 sm:flex-row">

                <a href="{{ route('owner.tenants.index') }}"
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