<h1>Dashboard Pemilik Kos</h1>

<p>Selamat datang, {{ auth()->user()->name }}</p>

<ul>
    <li>Total Kamar: {{ $totalRooms }}</li>
    <li>Kamar Tersedia: {{ $availableRooms }}</li>
    <li>Kamar Terisi: {{ $occupiedRooms }}</li>
    <li>Kamar Perbaikan: {{ $maintenanceRooms }}</li>
    <li>Total Penyewa Aktif: {{ $totalTenants }}</li>
    <li>Total Tipe Kamar: {{ $totalRoomTypes }}</li>
    <li>Total Pembayaran: {{ $totalPayments }}</li>
    <li>Total Pendapatan: Rp {{ number_format($totalRevenue, 0, ',', '.') }}</li>
</ul>