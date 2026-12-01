<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kos Nyaman | Temukan Kamar Impianmu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta name="description" content="Temukan kamar kos nyaman, bersih, dan terjangkau. Pilih kamar dan hubungi pemilik melalui WhatsApp.">
</head>

<body class="bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-gray-100">

    @php
        // GANTI dengan nomor WhatsApp owner.
        // Format: 62 + nomor, tanpa +, spasi, atau angka 0 di awal.
        $ownerWhatsApp = '6281331184338';
    @endphp

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 border-b border-gray-200 bg-white/90 backdrop-blur-md dark:border-gray-800 dark:bg-gray-950/90">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <a href="/" class="text-xl font-bold tracking-tight text-blue-600 dark:text-blue-400">
                <span class="text-2xl">🏠</span> Kos Nyaman
            </a>

            <div class="flex items-center gap-5">
                <a href="#kamar"
                   class="hidden text-sm font-medium hover:text-blue-600 sm:block">
                    Kamar
                </a>

                <a href="#tentang"
                   class="hidden text-sm font-medium hover:text-blue-600 sm:block">
                    Tentang
                </a>

                <a href="{{ route('login') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                  Login
                </a>
            </div>

        </div>
    </nav>

    {{-- HERO --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700 text-white">

        <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 md:grid-cols-2 md:py-28">

            <div>
                <span class="inline-block rounded-full border border-white/30 bg-white/10 px-4 py-2 text-sm">
                    Hunian nyaman & terjangkau
                </span>

                <h1 class="mt-6 text-4xl font-extrabold leading-tight md:text-6xl">
                    Temukan Tempat Tinggal
                    <span class="text-blue-200">yang Nyaman</span>
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-relaxed text-blue-100">
                    Temukan kamar kos yang sesuai dengan kebutuhanmu.
                    Lingkungan nyaman, pilihan kamar beragam, dan proses pemesanan mudah
                    melalui WhatsApp.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">

                    <a href="#kamar"
                       class="rounded-xl bg-white px-6 py-3 font-bold text-blue-700 transition hover:bg-blue-100">
                        Lihat Kamar
                    </a>

                    <a href="https://wa.me/{{ $ownerWhatsApp }}"
                       target="_blank"
                       class="rounded-xl border border-white/40 px-6 py-3 font-bold text-white transition hover:bg-white/10">
                        Chat WhatsApp
                    </a>

                </div>
            </div>

            <div class="relative">
                <div class="rounded-3xl border border-white/20 bg-white/10 p-4 shadow-2xl backdrop-blur-sm">
                    <div class="flex min-h-72 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-300 to-indigo-300 text-8xl">
                        🏡
                    </div>

                    <div class="mt-5">
                        <p class="text-xl font-bold">Hunian untuk kenyamananmu</p>
                        <p class="mt-2 text-blue-100">
                            Pilih kamar, lihat detail, dan pesan langsung kepada pemilik.
                        </p>
                    </div>
                </div>

                <div class="absolute -bottom-5 -left-5 -z-10 h-32 w-32 rounded-full bg-blue-300/30 blur-2xl"></div>
            </div>

        </div>
    </section>

    {{-- KEUNGGULAN --}}
    <section id="tentang" class="mx-auto max-w-7xl px-6 py-16">

        <div class="mb-12 text-center">
            <h2 class="text-3xl font-bold">Mengapa Memilih Kos Kami?</h2>

            <p class="mt-3 text-gray-500 dark:text-gray-400">
                Kenyamanan tempat tinggal dimulai dari pilihan yang tepat.
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="text-4xl">🛏️</div>
                <h3 class="mt-4 text-lg font-bold">Kamar Nyaman</h3>
                <p class="mt-2 text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                    Pilihan kamar untuk menunjang aktivitas dan istirahat sehari-hari.
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="text-4xl">💰</div>
                <h3 class="mt-4 text-lg font-bold">Harga Terjangkau</h3>
                <p class="mt-2 text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                    Tersedia berbagai pilihan kamar dengan harga yang dapat disesuaikan.
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="text-4xl">📱</div>
                <h3 class="mt-4 text-lg font-bold">Pesan Mudah</h3>
                <p class="mt-2 text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                    Hubungi pemilik secara langsung melalui WhatsApp untuk menanyakan kamar.
                </p>
            </div>

        </div>

    </section>

    {{-- DAFTAR KAMAR --}}
    <section id="kamar" class="bg-gray-100 py-16 dark:bg-gray-900/50">

        <div class="mx-auto max-w-7xl px-6">

            <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">

                <div>
                    <p class="font-semibold text-blue-600 dark:text-blue-400">
                        PILIHAN HUNIAN
                    </p>

                    <p class="mt-3 text-gray-500 dark:text-gray-400">
                        Pilih kamar yang sesuai dengan kebutuhanmu.
                    </p>
                </div>

                <div class="rounded-xl bg-white px-4 py-3 text-sm shadow-sm dark:bg-gray-900">
                    <span class="font-semibold">{{ $rooms->count() }}</span>
                    kamar tersedia
                </div>

            </div>

            @if($rooms->count() > 0)

                <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach($rooms as $room)

                        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:border-gray-800 dark:bg-gray-950">

                            {{-- FOTO KAMAR --}}
                            <div class="relative h-56 bg-gray-200 dark:bg-gray-800">

                                @if($room->photo)
                                    <img
                                        src="{{ asset('storage/' . $room->photo) }}"
                                        alt="Foto kamar {{ $room->room_number }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-full items-center justify-center bg-gradient-to-br from-blue-100 to-indigo-200 text-7xl dark:from-gray-800 dark:to-gray-700">
                                        🛏️
                                    </div>
                                @endif

                                <div class="absolute left-4 top-4">
                                    <span class="rounded-full bg-green-600 px-3 py-1 text-xs font-semibold text-white shadow">
                                        Tersedia
                                    </span>
                                </div>

                            </div>

                            {{-- DETAIL KAMAR --}}
                            <div class="p-6">

                                <div class="flex items-start justify-between gap-3">

                                    <div>
                                        <h3 class="text-xl font-bold">
                                            Kamar {{ $room->room_number }}
                                        </h3>
                                      <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        Tipe Kamar : {{ $room->roomType->name ?? '-'}}
                                      </p>
                                    </div>

                                </div>

                                <div class="mt-4">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">
                                        Harga sewa
                                    </span>

                                    <p class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">
                                        Rp {{ number_format($room->price, 0, ',', '.') }}
                                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                            / bulan
                                        </span>
                                    </p>
                                </div>

                                {{-- DESKRIPSI --}}
                                @if($room->description)
                                    <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                                        {{ $room->description }}
                                    </p>
                                @endif

                                {{-- FASILITAS --}}
                                @if($room->roomType && $room->roomType->facilities)
                                    <div class="mt-4">

                                        <p class="mb-2 text-sm font-semibold">
                                            Fasilitas
                                        </p>

                                        <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                                            {{ $room->roomType->facilities }}
                                        </p>

                                    </div>
                                @endif

                                {{-- PESAN WHATSAPP --}}
                                @php
                                    $message = "Halo Owner, saya tertarik untuk memesan kamar kos.\n\n"
                                        . "Nomor kamar: {$room->room_number}\n"
                                        . "Tipe kamar: " . ($room->roomType->name ?? '-') . "\n"
                                        . "Harga: Rp " . number_format($room->price, 0, ',', '.') . " per bulan\n\n"
                                        . "Apakah kamar tersebut masih tersedia? Saya ingin mendapatkan informasi lebih lanjut.";

                                    $waLink = 'https://wa.me/' . $ownerWhatsApp
                                        . '?text=' . urlencode($message);
                                @endphp

                                <a href="{{ $waLink }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 font-bold text-white transition hover:bg-green-700">

                                    <span>💬</span>
                                    <span>Pesan Kamar</span>

                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center dark:border-gray-800 dark:bg-gray-950">

                    <div class="text-6xl">🏠</div>

                    <h3 class="mt-5 text-xl font-bold">
                        Belum Ada Kamar Tersedia
                    </h3>

                    <p class="mt-3 text-gray-500 dark:text-gray-400">
                        Saat ini belum ada kamar kosong. Silakan hubungi owner untuk informasi lebih lanjut.
                    </p>

                    <a href="https://wa.me/{{ $ownerWhatsApp }}"
                       target="_blank"
                       class="mt-6 inline-flex rounded-xl bg-green-600 px-6 py-3 font-semibold text-white hover:bg-green-700">
                        Hubungi Owner
                    </a>

                </div>

            @endif

        </div>

    </section>

    {{-- CTA --}}
    <section class="bg-blue-700 py-16 text-white">

        <div class="mx-auto max-w-4xl px-6 text-center">

            <h2 class="text-3xl font-bold md:text-4xl">
                Sudah Menemukan Kamar yang Cocok?
            </h2>

            <p class="mx-auto mt-4 max-w-2xl text-blue-100">
                Hubungi pemilik sekarang untuk mendapatkan informasi,
                melakukan konfirmasi, dan membicarakan proses pemesanan kamar.
            </p>

            <a href="https://wa.me/{{ $ownerWhatsApp }}"
               target="_blank"
               rel="noopener noreferrer"
               class="mt-8 inline-flex items-center gap-2 rounded-xl bg-white px-7 py-3 font-bold text-blue-700 transition hover:bg-blue-100">

                💬 Hubungi Owner melalui WhatsApp

            </a>

        </div>

    </section>

    {{-- FOOTER --}}
    <footer class="border-t border-gray-200 bg-white py-8 dark:border-gray-800 dark:bg-gray-950">

        <div class="mx-auto max-w-7xl px-6 text-center">

            <h3 class="text-lg font-bold text-blue-600 dark:text-blue-400">
                🏠 Kos Nyaman
            </h3>

            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Temukan hunian yang nyaman untuk kehidupan yang lebih baik.
            </p>

            <p class="mt-5 text-xs text-gray-400">
                &copy; {{ date('Y') }} Kos Nyaman. Semua hak dilindungi.
            </p>

        </div>

    </footer>

</body>
</html>