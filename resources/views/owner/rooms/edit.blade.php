<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kamar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Edit Kamar</h1>

    <form action="{{ route('owner.rooms.update', $room) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-2 font-medium">Tipe Kamar</label>
            <select name="room_type_id" class="w-full border rounded-lg p-3">
                @foreach($roomTypes as $type)
                    <option value="{{ $type->id }}"
                        @selected(old('room_type_id', $room->room_type_id) == $type->id)>
                        {{ $type->name }}
                    </option>
                @endforeach
            </select>
            @error('room_type_id')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Nomor Kamar</label>
            <input type="text" name="room_number"
                value="{{ old('room_number', $room->room_number) }}"
                class="w-full border rounded-lg p-3">
            @error('room_number')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Harga Sewa (Rp)</label>
            <input type="number" name="price"
                value="{{ old('price', $room->price) }}"
                min="0"
                class="w-full border rounded-lg p-3">
            @error('price')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Status Kamar</label>
            <select name="status" class="w-full border rounded-lg p-3">
                <option value="available" @selected(old('status', $room->status) == 'available')>Available</option>
                <option value="occupied" @selected(old('status', $room->status) == 'occupied')>Occupied</option>
                <option value="maintenance" @selected(old('status', $room->status) == 'maintenance')>Maintenance</option>
            </select>
            @error('status')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Foto Kamar</label>

            @if($room->photo)
                <img src="{{ asset('storage/'.$room->photo) }}"
                     class="w-40 h-28 object-cover rounded mb-3">
            @endif

            <input type="file" name="photo"
                accept="image/jpeg,image/png,image/webp"
                class="w-full border rounded-lg p-3">

            <p class="text-gray-500 text-sm mt-1">
                Kosongkan jika tidak ingin mengganti foto.
            </p>

            @error('photo')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block mb-2 font-medium">Deskripsi</label>
            <textarea name="description" rows="4"
                class="w-full border rounded-lg p-3">{{ old('description', $room->description) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                Perbarui
            </button>

            <a href="{{ route('owner.rooms.index') }}"
                class="bg-gray-200 px-5 py-2 rounded-lg">
                Kembali
            </a>
        </div>
    </form>
</div>

</body>
</html>