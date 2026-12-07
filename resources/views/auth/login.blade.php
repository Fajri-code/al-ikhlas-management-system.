<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengurus - Masjid Al-Ikhlas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F6F3EA] min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden">

    {{-- Ornamen Sudut Islami Trio Mandala (4 Sudut) --}}
    @php
        // 12 kelopak runcing khas mandala islami
        $emeraldPetals = '';
        for ($i = 0; $i < 12; $i++) {
            $deg = $i * 30;
            $emeraldPetals .= "<g transform=\"rotate({$deg})\">
                <path d=\"M0 0 L15 -68 Q0 -92 -15 -68 Z\" fill=\"#115746\" stroke=\"#D2BC84\" stroke-width=\"1.4\"/>
                <path d=\"M0 -18 L9 -58 Q0 -75 -9 -58 Z\" fill=\"#176B56\" stroke=\"#E5D4A3\" stroke-width=\"0.9\"/>
                <path d=\"M0 -30 Q5 -45 0 -62 Q-5 -45 0 -30 Z\" fill=\"#C9B176\" fill-opacity=\"0.65\"/>
                <circle cx=\"0\" cy=\"-74\" r=\"1.6\" fill=\"#EFE2C0\"/>
            </g>";
        }

        // 8 kelopak untuk mandala pendamping warna krem-emas
        $creamPetals = '';
        for ($i = 0; $i < 8; $i++) {
            $deg = $i * 45;
            $creamPetals .= "<g transform=\"rotate({$deg})\">
                <path d=\"M0 0 L13 -44 Q0 -62 -13 -44 Z\" fill=\"#FBF8F1\" stroke=\"#C9B78D\" stroke-width=\"1.1\"/>
                <path d=\"M0 -14 L7 -38 Q0 -50 -7 -38 Z\" fill=\"#F3ECDC\" stroke=\"#D3C29B\" stroke-width=\"0.8\"/>
                <circle cx=\"0\" cy=\"-49\" r=\"1.3\" fill=\"#C9B78D\"/>
            </g>";
        }

        $cornerSvg = <<<SVG
        <svg viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <!-- Mandala Pendamping Kanan (di belakang) -->
            <g transform="translate(132, 0)" opacity="0.9">
                {$creamPetals}
                <circle cx="0" cy="0" r="22" fill="#FBF8F1" stroke="#C9B78D" stroke-width="1"/>
                <circle cx="0" cy="0" r="11" fill="#EFE6D2" stroke="#C9B78D" stroke-width="0.9"/>
            </g>

            <!-- Mandala Pendamping Bawah (di belakang) -->
            <g transform="translate(0, 132)" opacity="0.9">
                {$creamPetals}
                <circle cx="0" cy="0" r="22" fill="#FBF8F1" stroke="#C9B78D" stroke-width="1"/>
                <circle cx="0" cy="0" r="11" fill="#EFE6D2" stroke="#C9B78D" stroke-width="0.9"/>
            </g>

            <!-- Mandala Utama Hijau Zamrud di Sudut (0,0) -->
            <g transform="translate(0, 0)">
                <circle cx="0" cy="0" r="88" fill="#E8DEC2" fill-opacity="0.5"/>
                {$emeraldPetals}
                <circle cx="0" cy="0" r="40" fill="#0E4739" stroke="#DFCE9B" stroke-width="1.4"/>
                <circle cx="0" cy="0" r="29" fill="#166450" stroke="#EFE2C0" stroke-width="0.9" stroke-dasharray="3 2.5"/>
                <circle cx="0" cy="0" r="16" fill="#C9B176" stroke="#F7EED7" stroke-width="1.2"/>
                <circle cx="0" cy="0" r="7" fill="#0E4739"/>
            </g>
        </svg>
        SVG;
    @endphp

    <div class="fixed top-0 left-0 w-36 h-36 sm:w-52 sm:h-52 pointer-events-none select-none z-0">
        {!! $cornerSvg !!}
    </div>
    <div class="fixed top-0 right-0 w-36 h-36 sm:w-52 sm:h-52 pointer-events-none select-none z-0 -scale-x-100">
        {!! $cornerSvg !!}
    </div>
    <div class="fixed bottom-0 left-0 w-36 h-36 sm:w-52 sm:h-52 pointer-events-none select-none z-0 -scale-y-100">
        {!! $cornerSvg !!}
    </div>
    <div class="fixed bottom-0 right-0 w-36 h-36 sm:w-52 sm:h-52 pointer-events-none select-none z-0 -scale-x-100 -scale-y-100">
        {!! $cornerSvg !!}
    </div>

    {{-- Card Login --}}
    <div class="relative z-10 bg-white/95 w-full max-w-md rounded-xl border border-emerald-900/25 shadow-sm p-6 sm:p-8 overflow-hidden">
        {{-- Motif Arabesque Lengkung Islami Lembut di Dalam Card (Senada dengan Ornamen Sudut) --}}
        <svg class="absolute inset-0 w-full h-full pointer-events-none select-none opacity-[0.08]" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="islamic-batik" width="60" height="60" patternUnits="userSpaceOnUse">
                    <!-- Kisi lengkung kubah / arabesque halus tanpa garis kotak kaku -->
                    <path d="M30 0 C38 14 46 22 60 30 C46 38 38 46 30 60 C22 46 14 38 0 30 C14 22 22 14 30 0 Z"
                          fill="none" stroke="#7c7056" stroke-width="1.2"/>
                    <path d="M30 10 C35 20 40 25 50 30 C40 35 35 40 30 50 C25 40 20 35 10 30 C20 25 25 20 30 10 Z"
                          fill="none" stroke="#7c7056" stroke-width="0.9"/>
                    <path d="M0 0 C10 10 10 20 0 30 C10 40 10 50 0 60 M60 0 C50 10 50 20 60 30 C50 40 50 50 60 60"
                          fill="none" stroke="#7c7056" stroke-width="0.9"/>
                    <circle cx="30" cy="30" r="3" fill="#7c7056"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#islamic-batik)"/>
        </svg>

        <div class="relative z-10">
        <div class="text-center mb-6 pb-5 border-b border-stone-200/80">
            <h1 class="text-2xl font-bold text-emerald-800 tracking-tight">Masjid Al-Ikhlas</h1>
            <p class="text-sm text-stone-500 mt-1">Login Pengurus / Bendahara DKM</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-stone-700 mb-1">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full px-3.5 py-2.5 bg-white text-stone-800 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-700/30 focus:border-emerald-700"
                    placeholder="Masukkan email pengurus"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-stone-700 mb-1">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    class="w-full px-3.5 py-2.5 bg-white text-stone-800 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-700/30 focus:border-emerald-700"
                    placeholder="••••••••"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-emerald-800 hover:bg-emerald-900 text-white font-semibold py-2.5 rounded-lg transition cursor-pointer"
            >
                Masuk
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ url('/') }}" class="text-sm text-stone-500 hover:text-emerald-800">
                ← Kembali ke Halaman Publik
            </a>
        </div>
        </div>
    </div>

</body>
</html>
