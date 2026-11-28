
@extends('layouts.app')

@section('title', 'Edit Kamar')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <a href="{{ route('owner.rooms.index') }}"
           class="text-sm text-blue-600 hover:underline">
            ← Kembali ke Daftar Kamar
        </a>

        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mt-3">
            Edit Kamar {{ $room->room_number }}
        </h1>

        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Perbarui informasi kamar kos.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">

        <form action="{{ route('owner.rooms.update', $room->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label for="room_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Nomor Kamar
                </label>

                <input type="text"
                       id="room_number"
                       name="room_number"
                       value="{{ old('room_number', $room->room_number) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                @error('room_number')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="room_type_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Tipe Kamar
                </label>

                <select id="room_type_id"
                        name="room_type_id"
                        required
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                    @foreach($roomTypes as $roomType)
                        <option value="{{ $roomType->id }}"
                            {{ old('room_type_id', $room->room_type_id) == $roomType->id ? 'selected' : '' }}>
                            {{ $roomType->name }} - Rp {{ number_format($roomType->base_price, 0, ',', '.') }}
                        </option>
                    @endforeach

                </select>

                @error('room_type_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Harga Sewa (Rp)
                </label>

                <input type="number"
                       id="price"
                       name="price"
                       value="{{ old('price', $room->price) }}"
                       min="0"
                       step="1"
                       required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

                @error('price')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Status Kamar
                </label>

                <select id="status"
                        name="status"
                        required
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">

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
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            @if($room->photo)
                <div>
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Foto Saat Ini
                    </p>

                    <img src="{{ asset('storage/' . $room->photo) }}"
                         alt="Foto kamar {{ $room->room_number }}"
                         class="w-48 h-36 rounded-lg object-cover">
                </div>
            @endif

            <div>
                <label for="photo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Ganti Foto Kamar
                </label>

                <input type="file"
                       id="photo"
                       name="photo"
                       accept=".jpg,.jpeg,.png,.webp"
                       class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-3 text-gray-800 dark:text-white">

                @error('photo')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                    Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                </p>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Deskripsi Kamar
                </label>

                <textarea id="description"
                          name="description"
                          rows="4"
                          class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-gray-800 dark:text-white">{{ old('description', $room->description) }}</textarea>

                @error('description')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 border-t border-gray-200 dark:border-gray-700 pt-5">
                <a href="{{ route('owner.rooms.index') }}"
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
