@extends('layouts.app')

@section('title', 'Edit Kamar')
@section('header', 'Edit Kamar')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <h1 class="mt-3 text-2xl font-bold text-white">
            Edit Kamar {{ $room->room_number }}
        </h1>

        <p class="mt-1 text-sm text-slate-400">
            Perbarui informasi kamar kos.
        </p>
    </div>

    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">

        <form action="{{ route('owner.rooms.update', $room->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label for="room_number" class="mb-2 block text-sm font-medium text-slate-300">
                    Nomor Kamar <span class="text-red-400">*</span>
                </label>

                <input type="text"
                       id="room_number"
                       name="room_number"
                       value="{{ old('room_number', $room->room_number) }}"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('room_number')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="room_type_id" class="mb-2 block text-sm font-medium text-slate-300">
                    Tipe Kamar <span class="text-red-400">*</span>
                </label>

                <select id="room_type_id"
                        name="room_type_id"
                        required
                        class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                    @foreach($roomTypes as $roomType)
                        <option value="{{ $roomType->id }}" {{ old('room_type_id', $room->room_type_id) == $roomType->id ? 'selected' : '' }}>
                            {{ $roomType->name }} - Rp {{ number_format($roomType->base_price, 0, ',', '.') }}
                        </option>
                    @endforeach

                </select>

                @error('room_type_id')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price" class="mb-2 block text-sm font-medium text-slate-300">
                    Harga Sewa (Rp) <span class="text-red-400">*</span>
                </label>

                <input type="number"
                       id="price"
                       name="price"
                       value="{{ old('price', $room->price) }}"
                       min="0"
                       step="1"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                @error('price')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="mb-2 block text-sm font-medium text-slate-300">
                    Status Kamar <span class="text-red-400">*</span>
                </label>

                <select id="status"
                        name="status"
                        required
                        class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                    <option value="available" {{ old('status', $room->status) === 'available' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="occupied" {{ old('status', $room->status) === 'occupied' ? 'selected' : '' }}>
                        Terisi
                    </option>

                    <option value="maintenance" {{ old('status', $room->status) === 'maintenance' ? 'selected' : '' }}>
                        Perbaikan
                    </option>

                </select>

                @error('status')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            @if($room->photo)
                <div>
                    <p class="mb-2 text-sm font-medium text-slate-300">
                        Foto Saat Ini
                    </p>

                    <img src="{{ asset('storage/' . $room->photo) }}"
                         alt="Foto kamar {{ $room->room_number }}"
                         class="h-36 w-48 rounded-xl border border-slate-700 object-cover">
                </div>
            @endif

            <div>
                <label for="photo" class="mb-2 block text-sm font-medium text-slate-300">
                    Ganti Foto Kamar
                </label>

                <input type="file"
                       id="photo"
                       name="photo"
                       accept=".jpg,.jpeg,.png,.webp"
                       class="block w-full rounded-xl border border-slate-700 bg-slate-800/80 px-3 py-2 text-sm text-slate-300 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-blue-500">

                @error('photo')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-xs text-slate-400">
                    Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                </p>
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-slate-300">
                    Deskripsi Kamar
                </label>

                <textarea id="description"
                          name="description"
                          rows="4"
                          class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('description', $room->description) }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-800 pt-5 sm:flex-row">
                <a href="{{ route('owner.rooms.index') }}"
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