<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['mosque_name'] }} - Transparansi Keuangan & Informasi Jamaah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .tabular-nums { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-[#F6F3EA] min-h-screen text-stone-800 antialiased relative overflow-x-hidden">

    {{-- Motif Arabesque Pudar di Latar Belakang --}}
    <svg class="fixed inset-0 w-full h-full pointer-events-none select-none opacity-[0.05] z-0" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <pattern id="public-arabesque" width="64" height="64" patternUnits="userSpaceOnUse">
                <path d="M32 0 C40 15 49 24 64 32 C49 40 40 49 32 64 C24 49 15 40 0 32 C15 24 24 15 32 0 Z"
                      fill="none" stroke="#7c7056" stroke-width="1.1"/>
                <circle cx="32" cy="32" r="3" fill="#7c7056"/>
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#public-arabesque)"/>
    </svg>

    {{-- Navbar Hijau Zamrud --}}
    <nav class="relative z-10 bg-[#10493B] text-white shadow-sm overflow-hidden">
        <svg class="absolute inset-0 w-full h-full pointer-events-none select-none opacity-[0.07]" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="nav-arabesque" width="52" height="52" patternUnits="userSpaceOnUse">
                    <path d="M26 0 C33 12 40 19 52 26 C40 33 33 40 26 52 C19 40 12 33 0 26 C12 19 19 12 26 0 Z"
                          fill="none" stroke="#EFE2C0" stroke-width="1"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#nav-arabesque)"/>
        </svg>

        <div class="relative z-10 w-full px-4 sm:px-6 lg:px-10 py-4 flex justify-between items-center gap-3">
            <div class="min-w-0">
                <h1 class="font-bold text-base sm:text-lg text-[#F5EAD0] tracking-tight truncate">{{ $settings['mosque_name'] }}</h1>
                <p class="text-[11px] sm:text-xs text-emerald-100/80 truncate">Portal Transparansi Keuangan & Layanan Jamaah</p>
            </div>
        </div>
    </nav>

    <main class="relative z-10 w-full px-4 sm:px-6 lg:px-10 py-6 space-y-6">

        @if (session('infaq_success'))
            <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm shadow-sm">
                {{ session('infaq_success') }}
            </div>
        @endif

        {{-- Banner Sambutan & Jadwal Sholat --}}
        <section class="relative bg-white/95 border border-emerald-900/20 border-b-2 border-b-emerald-800/70 rounded-xl p-5 sm:p-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-800">
                        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                    </p>
                    <h2 class="text-xl sm:text-2xl font-bold text-stone-900 mt-1">
                        Laporan Keuangan & Informasi Masjid
                    </h2>
                    <p class="text-sm text-stone-500 mt-1 max-w-2xl">
                        Seluruh pemasukan, pengeluaran, dan penyaluran zakat dicatat secara terbuka untuk jamaah Masjid Al-Ikhlas.
                    </p>
                </div>

                {{-- Jadwal Sholat Hari Ini --}}
                <div class="bg-[#FAF8F2] border border-emerald-900/15 rounded-lg p-3 sm:p-3.5 w-full lg:w-auto lg:shrink-0">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-semibold text-emerald-900">Jadwal Sholat Hari Ini (WIB)</span>
                        <span id="prayer-city" class="text-[11px] text-stone-500">{{ $settings['prayer_city'] }}</span>
                    </div>
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-1.5 sm:gap-2 text-center">
                        <div class="bg-white border border-stone-200/80 rounded px-2 py-1.5">
                            <p class="text-[10px] text-stone-500">Subuh</p>
                            <p id="pt-subuh" class="text-xs font-bold text-stone-800 tabular-nums">04:35</p>
                        </div>
                        <div class="bg-white border border-stone-200/80 rounded px-2 py-1.5">
                            <p class="text-[10px] text-stone-500">Dzuhur</p>
                            <p id="pt-dzuhur" class="text-xs font-bold text-stone-800 tabular-nums">11:55</p>
                        </div>
                        <div class="bg-white border border-stone-200/80 rounded px-2 py-1.5">
                            <p class="text-[10px] text-stone-500">Ashar</p>
                            <p id="pt-ashar" class="text-xs font-bold text-stone-800 tabular-nums">15:15</p>
                        </div>
                        <div class="bg-white border border-stone-200/80 rounded px-2 py-1.5">
                            <p class="text-[10px] text-stone-500">Maghrib</p>
                            <p id="pt-maghrib" class="text-xs font-bold text-stone-800 tabular-nums">17:58</p>
                        </div>
                        <div class="bg-white border border-stone-200/80 rounded px-2 py-1.5">
                            <p class="text-[10px] text-stone-500">Isya</p>
                            <p id="pt-isya" class="text-xs font-bold text-stone-800 tabular-nums">19:10</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3 Kartu Ringkasan Kas --}}
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="relative bg-white/95 p-5 rounded-xl border border-emerald-900/15 shadow-sm overflow-hidden">
                @include('admin.partials.card-floral')
                <div class="relative z-10">
                    <p class="text-xs font-medium uppercase tracking-wide text-stone-500">Saldo Kas Saat Ini</p>
                    <p class="text-2xl font-bold text-stone-900 mt-1.5 tabular-nums">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-stone-400 mt-2">Akumulasi dana kas bersih masjid</p>
                </div>
            </div>

            <div class="relative bg-white/95 p-5 rounded-xl border border-emerald-900/15 shadow-sm overflow-hidden">
                @include('admin.partials.card-floral')
                <div class="relative z-10">
                    <p class="text-xs font-medium uppercase tracking-wide text-stone-500">Total Pemasukan</p>
                    <p class="text-2xl font-bold text-emerald-700 mt-1.5 tabular-nums">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-stone-400 mt-2">Infaq, kotak amal, dan donasi</p>
                </div>
            </div>

            <div class="relative bg-white/95 p-5 rounded-xl border border-emerald-900/15 shadow-sm overflow-hidden">
                @include('admin.partials.card-floral')
                <div class="relative z-10">
                    <p class="text-xs font-medium uppercase tracking-wide text-stone-500">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-red-700 mt-1.5 tabular-nums">
                        Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-stone-400 mt-2">Operasional, perawatan, dan kegiatan</p>
                </div>
            </div>
        </section>

        {{-- Zakat Fitrah & Rekening Infaq --}}
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            {{-- Ringkasan Zakat Fitrah Publik (Otomatis menyesuaikan musim Ramadhan / Arsip) --}}
            <div class="lg:col-span-2 relative bg-white/95 border border-emerald-900/15 border-t-2 border-t-emerald-800/60 rounded-xl shadow-sm overflow-hidden flex flex-col">
                <div class="relative px-5 py-4 border-b border-stone-200 overflow-hidden">
                    @include('admin.partials.table-bar-motif')
                    <div class="relative z-10 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-semibold text-stone-900 text-sm">
                                Transparansi Zakat Fitrah {{ $zakatMuzakki > 0 ? '(' . $zakatYear . ')' : '' }}
                            </h3>
                            <p class="text-xs text-stone-500 mt-0.5">
                                @if ($zakatMuzakki > 0 && $isZakatArchive)
                                    Arsip rekapitulasi Ramadhan {{ $zakatYear }} — penerimaan tahun ini dibuka saat Ramadhan.
                                @elseif ($zakatMuzakki > 0)
                                    Rekapitulasi penerimaan dan penyaluran UPZ {{ $settings['mosque_name'] }}.
                                @else
                                    Unit Pengumpul Zakat (UPZ) {{ $settings['mosque_name'] }} — Dibuka setiap bulan Ramadhan.
                                @endif
                            </p>
                        </div>

                        @if ($zakatMuzakki > 0)
                            <span class="px-2.5 py-1 text-xs font-medium rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200/70">
                                {{ $zakatDisbursed }} / {{ $zakatMuzakki }} Disalurkan
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium rounded-md bg-amber-50 text-amber-800 border border-amber-200/80">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Menunggu Ramadhan
                            </span>
                        @endif
                    </div>
                </div>

                <div class="relative p-5 flex-1 flex flex-col justify-between">
                    @include('admin.partials.card-floral')
                    <div class="relative z-10">
                        @if ($zakatMuzakki > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <div class="bg-[#FAF8F2] border border-stone-200/80 rounded-lg p-3">
                                    <p class="text-[11px] text-stone-500">Total Muzakki</p>
                                    <p class="text-base font-bold text-stone-900 tabular-nums mt-0.5">{{ number_format($zakatMuzakki, 0, ',', '.') }}</p>
                                </div>
                                <div class="bg-[#FAF8F2] border border-stone-200/80 rounded-lg p-3">
                                    <p class="text-[11px] text-stone-500">Total Jiwa</p>
                                    <p class="text-base font-bold text-stone-900 tabular-nums mt-0.5">{{ number_format($zakatPeople, 0, ',', '.') }} Jiwa</p>
                                </div>
                                <div class="bg-[#FAF8F2] border border-stone-200/80 rounded-lg p-3">
                                    <p class="text-[11px] text-stone-500">Beras Terkumpul</p>
                                    <p class="text-base font-bold text-emerald-700 tabular-nums mt-0.5">{{ rtrim(rtrim(number_format($zakatRiceKg, 2, ',', '.'), '0'), ',') }} Kg</p>
                                </div>
                                <div class="bg-[#FAF8F2] border border-stone-200/80 rounded-lg p-3">
                                    <p class="text-[11px] text-stone-500">Uang Terkumpul</p>
                                    <p class="text-base font-bold text-emerald-700 tabular-nums mt-0.5">Rp {{ number_format($zakatMoney, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-3">
                                <div class="bg-[#FAF8F2] border border-emerald-900/10 rounded-lg p-3.5">
                                    <p class="text-[11px] font-medium uppercase tracking-wide text-emerald-800">Takaran Fitrah</p>
                                    <p class="text-sm font-bold text-stone-900 mt-1">2,5 Kg Beras / Jiwa</p>
                                    <p class="text-xs text-stone-500 mt-0.5">Atau uang senilai beras setempat</p>
                                </div>
                                <div class="bg-[#FAF8F2] border border-emerald-900/10 rounded-lg p-3.5">
                                    <p class="text-[11px] font-medium uppercase tracking-wide text-emerald-800">Penyaluran Amanah</p>
                                    <p class="text-sm font-bold text-stone-900 mt-1">8 Golongan Asnaf</p>
                                    <p class="text-xs text-stone-500 mt-0.5">Dikelola khusus oleh UPZ masjid</p>
                                </div>
                                <div class="bg-[#FAF8F2] border border-emerald-900/10 rounded-lg p-3.5">
                                    <p class="text-[11px] font-medium uppercase tracking-wide text-emerald-800">Bukti Penerimaan</p>
                                    <p class="text-sm font-bold text-stone-900 mt-1">Struk & Laporan Publik</p>
                                    <p class="text-xs text-stone-500 mt-0.5">Rekap tampil otomatis saat Ramadhan</p>
                                </div>
                            </div>
                            <p class="text-xs text-stone-500">
                                Di luar bulan Ramadhan, jamaah tetap dapat menyalurkan infaq, sedekah, atau donasi operasional melalui rekening resmi DKM.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Info Rekening Infaq / Donasi --}}
            <div class="relative bg-[#10493B] text-white rounded-xl p-5 shadow-sm overflow-hidden flex flex-col justify-between">
                <svg class="absolute right-0 bottom-0 w-32 h-32 pointer-events-none select-none opacity-10" viewBox="0 0 120 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="90" cy="80" r="55" stroke="#EFE2C0" stroke-width="1.5"/>
                    <circle cx="90" cy="80" r="35" stroke="#EFE2C0" stroke-width="1.2" stroke-dasharray="4 3"/>
                </svg>

                <div class="relative z-10">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#E6D5A9]">Salurkan Infaq & Sedekah</p>
                    <h3 class="text-base font-bold text-white mt-1">Rekening Resmi {{ $settings['mosque_name'] }}</h3>
                    <div class="mt-3 bg-white/10 border border-white/15 rounded-lg p-3">
                        <p class="text-xs text-emerald-100/80">{{ $settings['bank_name'] }}</p>
                        <p id="rekening-number" class="text-lg font-bold tracking-wider text-[#F5EAD0] tabular-nums mt-0.5">{{ $settings['bank_account'] }}</p>
                        <p class="text-xs text-emerald-100/80 mt-0.5">{{ $settings['bank_holder'] }}</p>
                    </div>
                </div>

                <div class="relative z-10 mt-4 space-y-2">
                    <button type="button" onclick="copyRekening()"
                            class="w-full py-2 px-3 bg-[#F5EAD0] hover:bg-white text-[#10493B] text-xs font-semibold rounded-lg transition cursor-pointer">
                        <span id="copy-btn-text">Salin Nomor Rekening</span>
                    </button>

                    <button type="button" onclick="openInfaqModal()"
                            class="w-full py-2 px-3 bg-white/10 hover:bg-white/20 border border-white/25 text-white text-xs font-medium rounded-lg transition cursor-pointer">
                        Upload Bukti Transfer
                    </button>
                </div>
            </div>
        </section>

        {{-- Riwayat Transaksi Publik dengan Filter --}}
        <section class="bg-white/95 border border-emerald-900/15 border-t-2 border-t-emerald-800/60 rounded-xl shadow-sm overflow-hidden">
            <div class="relative px-5 py-4 border-b border-stone-200 overflow-hidden">
                @include('admin.partials.table-bar-motif')
                <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h2 class="font-semibold text-stone-900 text-sm">Catatan Kas Masjid</h2>
                        <p class="text-xs text-stone-500 mt-0.5">Gunakan filter di bawah untuk melihat riwayat pemasukan & pengeluaran per periode.</p>
                    </div>
                </div>
            </div>

            {{-- Filter Publik --}}
            <form method="GET" action="{{ route('home') }}" class="p-4 bg-[#FAF8F2] border-b border-stone-200">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari keterangan..."
                           class="w-full px-3 py-1.5 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-700/30">

                    <select name="jenis" class="w-full px-3 py-1.5 text-sm bg-white border border-stone-300 rounded-md">
                        <option value="">Semua Jenis</option>
                        <option value="income" {{ request('jenis') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="expense" {{ request('jenis') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>

                    <select name="bulan" class="w-full px-3 py-1.5 text-sm bg-white border border-stone-300 rounded-md">
                        <option value="">Semua Bulan</option>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" {{ (string) request('bulan') === (string) $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>

                    <select name="tahun" class="w-full px-3 py-1.5 text-sm bg-white border border-stone-300 rounded-md">
                        <option value="">Semua Tahun</option>
                        @foreach (range(now()->year, now()->year - 5) as $y)
                            <option value="{{ $y }}" {{ (string) request('tahun') === (string) $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 px-3 py-1.5 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-medium rounded-md cursor-pointer">
                            Filter
                        </button>
                        <a href="{{ route('home') }}" class="px-3 py-1.5 bg-white border border-stone-300 text-stone-600 hover:bg-stone-100 text-sm rounded-md">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            @if ($transactions->isEmpty())
                <div class="p-8 text-center text-sm text-stone-500">
                    Tidak ada catatan transaksi yang sesuai dengan filter.
                </div>
            @else
                {{-- Tampilan HP --}}
                <div class="divide-y divide-stone-200/80 md:hidden">
                    @foreach ($transactions as $trx)
                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-block px-2 py-0.5 text-[11px] font-medium rounded {{ $trx->type === 'income' ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-800' }}">
                                    {{ $trx->category->name }}
                                </span>
                                <span class="text-xs text-stone-400 whitespace-nowrap">
                                    {{ $trx->transaction_date->locale('id')->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <p class="text-sm font-medium text-stone-900 leading-snug">{{ $trx->description }}</p>
                                <span class="text-base font-bold tabular-nums shrink-0 {{ $trx->type === 'income' ? 'text-emerald-700' : 'text-red-700' }}">
                                    {{ $trx->type === 'income' ? '+' : '-' }}Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Tampilan Desktop --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#FAF8F2] text-stone-600 text-xs uppercase border-b border-emerald-900/15">
                            <tr>
                                <th class="px-5 py-3 font-medium">Tanggal</th>
                                <th class="px-5 py-3 font-medium">Kategori</th>
                                <th class="px-5 py-3 font-medium">Keterangan</th>
                                <th class="px-5 py-3 font-medium text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($transactions as $trx)
                                <tr class="hover:bg-stone-50/70">
                                    <td class="px-5 py-3 text-stone-600 whitespace-nowrap">
                                        {{ $trx->transaction_date->format('d/m/Y') }}
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap">
                                        <span class="inline-block px-2 py-0.5 text-xs rounded {{ $trx->type === 'income' ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-800' }}">
                                            {{ $trx->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-stone-800">{{ $trx->description }}</td>
                                    <td class="px-5 py-3 text-right font-semibold tabular-nums whitespace-nowrap {{ $trx->type === 'income' ? 'text-emerald-700' : 'text-red-700' }}">
                                        {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($transactions->hasPages())
                    <div class="px-5 py-3 border-t border-stone-200 bg-stone-50/60">
                        {{ $transactions->links() }}
                    </div>
                @endif
            @endif
        </section>
    </main>

    {{-- Footer Masjid --}}
    <footer class="relative z-10 border-t border-emerald-900/15 bg-white/80 mt-8">
        <div class="w-full px-4 sm:px-6 lg:px-10 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-stone-500">
            <p class="font-medium text-stone-700">DKM {{ $settings['mosque_name'] }} — {{ $settings['mosque_address'] }}</p>
            <p>Sistem Pengelolaan Kas & Zakat Fitrah</p>
        </div>
    </footer>

    {{-- Modal Upload Bukti Transfer --}}
    <div id="infaq-modal" class="fixed inset-0 bg-stone-900/50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-xl border border-emerald-900/20 w-full max-w-md p-5 sm:p-6 shadow-xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-stone-200">
                <div>
                    <h3 class="font-bold text-emerald-900 text-base">Konfirmasi Transfer Infaq</h3>
                    <p class="text-xs text-stone-500">Kirim bukti transfer untuk diverifikasi bendahara.</p>
                </div>
                <button type="button" onclick="closeInfaqModal()" class="p-1 text-stone-400 hover:text-stone-700 cursor-pointer" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('infaq.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <div>
                    <label for="donor_name" class="block text-xs font-medium text-stone-700 mb-1">Nama Pengirim (Opsional)</label>
                    <input type="text" name="donor_name" id="donor_name" maxlength="120" value="{{ old('donor_name') }}"
                           placeholder="Kosongkan jika ingin ditulis Hamba Allah"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-700/30">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="amount" class="block text-xs font-medium text-stone-700 mb-1">Nominal (Rp)</label>
                        <input type="number" name="amount" id="amount" min="1000" step="1" required value="{{ old('amount') }}"
                               placeholder="Contoh: 100000"
                               class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-700/30 tabular-nums">
                    </div>

                    <div>
                        <label for="category_id" class="block text-xs font-medium text-stone-700 mb-1">Keperluan / Pos</label>
                        <select name="category_id" id="category_id"
                                class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-emerald-700/30">
                            <option value="">Infaq Umum</option>
                            @foreach ($incomeCategories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) old('category_id') === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-medium text-stone-700 mb-1">Catatan (Opsional)</label>
                    <input type="text" name="notes" id="notes" maxlength="255" value="{{ old('notes') }}"
                           placeholder="Contoh: Untuk renovasi tempat wudhu"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-700/30">
                </div>

                <div>
                    <label for="proof" class="block text-xs font-medium text-stone-700 mb-1">Foto / Screenshot Bukti Transfer</label>
                    <input type="file" name="proof" id="proof" required accept=".jpg,.jpeg,.png,.webp"
                           class="w-full text-xs text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-stone-300 file:text-xs file:font-medium file:bg-stone-50 file:text-stone-700 hover:file:bg-stone-100">
                    <p class="text-[11px] text-stone-400 mt-1">Format JPG, PNG, atau WEBP maksimal 2 MB.</p>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-stone-100">
                    <button type="button" onclick="closeInfaqModal()" class="px-4 py-2 text-xs font-medium text-stone-600 hover:bg-stone-100 rounded-lg cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                        Kirim Bukti Transfer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openInfaqModal() {
            const modal = document.getElementById('infaq-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeInfaqModal() {
            const modal = document.getElementById('infaq-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', openInfaqModal);
        @endif

        function copyRekening() {
            const rek = document.getElementById('rekening-number').innerText.replace(/\s+/g, '');
            const btnText = document.getElementById('copy-btn-text');
            if (navigator.clipboard) {
                navigator.clipboard.writeText(rek).then(() => {
                    btnText.innerText = 'Nomor Rekening Tersalin!';
                    setTimeout(() => { btnText.innerText = 'Salin Nomor Rekening'; }, 2000);
                });
            }
        }

        // Ambil jadwal sholat hari ini (tanggal & zona waktu WIB / Asia/Jakarta)
        const prayerCity = encodeURIComponent(@json($settings['prayer_city']));
        const todayWib = @json(now()->format('d-m-Y'));
        fetch(`https://api.aladhan.com/v1/timingsByCity/${todayWib}?city=${prayerCity}&country=Indonesia&method=20&timezonestring=Asia/Jakarta`)
            .then(res => res.ok ? res.json() : null)
            .then(data => {
                if (!data || !data.data || !data.data.timings) return;
                const t = data.data.timings;
                document.getElementById('pt-subuh').innerText = t.Fajr.slice(0, 5);
                document.getElementById('pt-dzuhur').innerText = t.Dhuhr.slice(0, 5);
                document.getElementById('pt-ashar').innerText = t.Asr.slice(0, 5);
                document.getElementById('pt-maghrib').innerText = t.Maghrib.slice(0, 5);
                document.getElementById('pt-isya').innerText = t.Isha.slice(0, 5);
            })
            .catch(() => {});
    </script>
</body>
</html>
