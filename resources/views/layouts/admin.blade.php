<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Pengurus') - Masjid Al-Ikhlas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .tabular-nums { font-variant-numeric: tabular-nums; }
        @media print {
            @page { size: A4; margin: 12mm; }
            .no-print { display: none !important; }
            body { background: #fff !important; font-size: 11px !important; }
            main { padding: 0 !important; }
            table { width: 100% !important; border-collapse: collapse !important; font-size: 11px !important; }
            thead { display: table-header-group; }
            tfoot { display: table-row-group; }
            tr { break-inside: avoid; page-break-inside: avoid; }
            th, td { padding: 4px 6px !important; }
        }
    </style>
</head>
<body class="bg-[#F6F3EA] text-stone-800 antialiased min-h-screen overflow-x-clip">

    {{-- Backdrop untuk drawer mobile --}}
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-stone-900/50 z-30 hidden lg:hidden no-print"></div>

    <div class="flex min-h-screen">
        {{-- Sidebar Hijau Zamrud Islami --}}
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#10493B] text-white flex flex-col transform -translate-x-full transition-transform duration-200 lg:translate-x-0 shadow-lg lg:shadow-none no-print overflow-hidden">
            {{-- Motif Arabesque Pudar di Sidebar --}}
            <svg class="absolute inset-0 w-full h-full pointer-events-none select-none opacity-[0.06]" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="sidebar-arabesque" width="56" height="56" patternUnits="userSpaceOnUse">
                        <path d="M28 0 C35 13 43 21 56 28 C43 35 35 43 28 56 C21 43 13 35 0 28 C13 21 21 13 28 0 Z"
                              fill="none" stroke="#EFE2C0" stroke-width="1.1"/>
                        <circle cx="28" cy="28" r="3" fill="#EFE2C0"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#sidebar-arabesque)"/>
            </svg>

            {{-- Header Sidebar --}}
            <div class="relative z-10 px-5 py-5 border-b border-white/10 flex items-center justify-center">
                <div class="text-center">
                    <a href="{{ route('dashboard') }}" class="block font-bold text-[#F5EAD0] tracking-wide text-lg leading-tight">
                        Masjid Al-Ikhlas
                    </a>
                    <span class="block text-[11px] uppercase tracking-widest text-emerald-200/80 mt-1">
                        Administrasi Keuangan
                    </span>
                </div>
                <button type="button" onclick="toggleSidebar()" class="lg:hidden absolute right-3 p-1.5 text-emerald-100 hover:text-white rounded" aria-label="Tutup menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Menu Navigasi --}}
            <nav class="relative z-10 flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white border-l-4 border-[#DFC98A]' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Ringkasan
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('transactions.*') ? 'bg-white/15 text-white border-l-4 border-[#DFC98A]' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Transaksi Kas
                </a>

                @php
                    $pendingInfaqCount = \App\Models\InfaqConfirmation::where('status', 'pending')->count();
                @endphp
                <a href="{{ route('infaq.index') }}"
                   class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('infaq.*') ? 'bg-white/15 text-white border-l-4 border-[#DFC98A]' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Verifikasi Infaq
                    </span>
                    @if ($pendingInfaqCount > 0)
                        <span class="px-1.5 py-0.5 text-[10px] font-bold bg-[#DFC98A] text-[#10493B] rounded-full">
                            {{ $pendingInfaqCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('zakat-fitrah.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('zakat-fitrah.*') ? 'bg-white/15 text-white border-l-4 border-[#DFC98A]' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Zakat Fitrah
                </a>

                <a href="{{ route('categories.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('categories.*') ? 'bg-white/15 text-white border-l-4 border-[#DFC98A]' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    Kategori
                </a>

                <a href="{{ route('reports.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('reports.*') ? 'bg-white/15 text-white border-l-4 border-[#DFC98A]' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Laporan Cetak
                </a>

                <a href="{{ route('users.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('users.*') ? 'bg-white/15 text-white border-l-4 border-[#DFC98A]' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    Kelola Pengurus
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('profile.*') ? 'bg-white/15 text-white border-l-4 border-[#DFC98A]' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profil & Password
                </a>

                <a href="{{ route('settings.edit') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('settings.*') ? 'bg-white/15 text-white border-l-4 border-[#DFC98A]' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Pengaturan Masjid
                </a>

                <div class="pt-4 mt-4 border-t border-white/10">
                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-emerald-100/85 hover:bg-white/10 hover:text-white transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Lihat Halaman Publik
                    </a>
                </div>
            </nav>

            {{-- Footer User & Logout --}}
            <div class="relative z-10 p-4 border-t border-white/10 bg-[#0C3A2E] text-center">
                <p class="text-xs font-semibold text-[#F5EAD0] tracking-wide truncate">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-emerald-200/75 truncate mt-0.5 mb-3">{{ auth()->user()->email }}</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-center px-3 py-2 text-xs font-semibold tracking-wide text-white bg-red-800/60 hover:bg-red-700/80 border border-red-400/30 rounded-lg transition cursor-pointer">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten dengan Motif Batik Pudar --}}
        <div class="flex-1 flex flex-col min-w-0 relative lg:pl-64">
            {{-- Motif Arabesque Pudar di Latar Belakang Konten --}}
            <svg class="fixed inset-0 w-full h-full pointer-events-none select-none opacity-[0.05] z-0 no-print" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="bg-arabesque" width="64" height="64" patternUnits="userSpaceOnUse">
                        <path d="M32 0 C40 15 49 24 64 32 C49 40 40 49 32 64 C24 49 15 40 0 32 C15 24 24 15 32 0 Z"
                              fill="none" stroke="#7c7056" stroke-width="1.1"/>
                        <circle cx="32" cy="32" r="3" fill="#7c7056"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#bg-arabesque)"/>
            </svg>

            {{-- Topbar Mobile --}}
            <header class="bg-[#10493B] text-white px-4 py-3 flex items-center justify-between lg:hidden sticky top-0 z-20 shadow-sm no-print">
                <button type="button" onclick="toggleSidebar()" class="p-1.5 -ml-1.5 text-emerald-100 hover:text-white rounded" aria-label="Buka menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <span class="font-semibold text-sm text-[#F5EAD0]">@yield('title', 'Panel Pengurus')</span>
                <a href="{{ route('transactions.create') }}" class="text-xs font-semibold text-[#F5EAD0] hover:text-white">
                    + Catat
                </a>
            </header>

            <main class="relative z-10 flex-1 p-4 sm:p-5 lg:p-6 w-full">
                {{-- Alert Sukses / Error --}}
                @if (session('success'))
                    <div class="mb-5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between no-print">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm flex items-center justify-between no-print">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
