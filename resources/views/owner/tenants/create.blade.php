<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penyewa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">Tambah Penyewa</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('owner.tenants.store') }}" method="POST">
        @csrf

        <div class="space-y-4">
            <div>
                <label class="block mb-1 font-medium">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border rounded-lg p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full border rounded-lg p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Password</label>
                <input type="password" name="password"
                       class="w-full border rounded-lg p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       class="w-full border rounded-lg p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Nomor Kamar</label>
                <select name="room_id" class="w-full border rounded-lg p-2" required>
                    <option value="">Pilih Kamar</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
                            {{ $room->room_number }} -
                            {{ $room->roomType->name }} -
                            Rp{{ number_format($room->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                @if($rooms->isEmpty())
                    <p class="text-sm text-red-600 mt-1">Tidak ada kamar tersedia.</p>
                @endif
            </div>

            <div>
                <label class="block mb-1 font-medium">Nomor KTP (16 digit)</label>
                <input type="text" name="ktp_number"
                       value="{{ old('ktp_number') }}"
                       maxlength="16" minlength="16"
                       inputmode="numeric"
                       class="w-full border rounded-lg p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Kontak Darurat</label>
                <input type="text" name="emergency_contact"
                       value="{{ old('emergency_contact') }}"
                       class="w-full border rounded-lg p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Tanggal Masuk</label>
                <input type="date" name="start_date"
                       value="{{ old('start_date') }}"
                       class="w-full border rounded-lg p-2" required>
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                Simpan
            </button>
            <a href="{{ route('owner.tenants.index') }}"
               class="bg-gray-300 px-5 py-2 rounded-lg">
                Kembali
            </a>
        </div>
    </form>
</div>
</body>
</html>