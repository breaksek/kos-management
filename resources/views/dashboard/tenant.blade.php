<h1>Dashboard Penyewa</h1>

<p>Selamat datang, {{ auth()->user()->name }}</p>

@if ($tenant)
    <h2>Informasi Kamar</h2>

    <p>Nomor Kamar: {{ $tenant->room->room_number }}</p>

    <p>Tipe Kamar: {{ $tenant->room->roomType->name }}</p>

    <p>Harga Kamar: Rp
        {{ number_format($tenant->room->price, 0, ',', '.') }}
    </p>
@else
    <p>Belum ada kamar aktif yang terdaftar.</p>
@endif

<h2>Riwayat Pembayaran</h2>

<p>Total Pembayaran: {{ $totalPayments }}</p>

<p>Pembayaran Lunas: {{ $paidPayments }}</p>