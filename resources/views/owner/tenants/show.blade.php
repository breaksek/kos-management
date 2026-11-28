<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penyewa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">Detail Penyewa</h1>

    <div class="space-y-4">
        <div>
            <p class="text-gray-500 text-sm">Nama</p>
            <p class="font-semibold">{{ $tenant->user->name }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Email</p>
            <p>{{ $tenant->user->email }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Nomor KTP</p>
            <p>{{ $tenant->ktp_number }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Kontak Darurat</p>
            <p>{{ $tenant->emergency_contact }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Kamar</p>
            <p>{{ $tenant->room->room_number }} - {{ $tenant->room->roomType->name }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Harga Kamar</p>
            <p>Rp{{ number_format($tenant->room->price, 0, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Tanggal Masuk</p>
            <p>{{ $tenant->start_date->format('d-m-Y') }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Status</p>
            <p>{{ ucfirst($tenant->status) }}</p>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <a href="{{ route('owner.tenants.edit', $tenant) }}"
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg">Edit</a>
        <a href="{{ route('owner.tenants.index') }}"
           class="bg-gray-300 px-4 py-2 rounded-lg">Kembali</a>
    </div>

    <h2 class="text-xl font-bold mt-8 mb-3">Riwayat Pembayaran</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3">Invoice</th>
                    <th class="p-3">Periode</th>
                    <th class="p-3">Jumlah</th>
                    <th class="p-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenant->payments as $payment)
                    <tr class="border-t">
                        <td class="p-3">{{ $payment->invoice_code }}</td>
                        <td class="p-3">{{ $payment->billing_month }}/{{ $payment->billing_year }}</td>
                        <td class="p-3">Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td class="p-3">{{ ucfirst($payment->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-3 text-center text-gray-500">
                            Belum ada pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>