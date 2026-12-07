<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Zakat Fitrah - {{ $zakatFitrah->receipt_number }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .tabular-nums { font-variant-numeric: tabular-nums; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
            .receipt-box { border: 0 !important; box-shadow: none !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-stone-100 min-h-screen py-6 px-4 text-stone-900 antialiased">

    {{-- Tombol Aksi --}}
    <div class="max-w-md mx-auto mb-4 flex items-center justify-between no-print">
        <a href="{{ route('zakat-fitrah.index') }}" class="text-sm text-stone-600 hover:text-stone-900">
            ← Kembali
        </a>
        <button type="button" onclick="window.print()"
                class="px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium rounded-md cursor-pointer">
            Cetak Struk
        </button>
    </div>

    {{-- Kertas Struk / Kwitansi --}}
    <div class="receipt-box max-w-md mx-auto bg-white border border-stone-300 rounded-md p-6 shadow-sm text-sm">
        <div class="text-center border-b border-dashed border-stone-400 pb-4 mb-4">
            <h1 class="font-bold text-base uppercase tracking-wide">UPZ / DKM Masjid Al-Ikhlas</h1>
            <p class="text-xs text-stone-600 mt-0.5">Bukti Penerimaan Zakat Fitrah</p>
        </div>

        <div class="space-y-2 text-xs sm:text-sm border-b border-dashed border-stone-400 pb-4 mb-4">
            <div class="flex justify-between gap-2">
                <span class="text-stone-500">No. Struk</span>
                <span class="font-mono font-semibold">{{ $zakatFitrah->receipt_number }}</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-stone-500">Tanggal</span>
                <span>{{ $zakatFitrah->paid_at->format('d/m/Y') }}</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-stone-500">Amil Penerima</span>
                <span>{{ $zakatFitrah->user?->name ?? 'Pengurus DKM' }}</span>
            </div>
        </div>

        <div class="space-y-2 text-xs sm:text-sm border-b border-dashed border-stone-400 pb-4 mb-4">
            <div class="flex justify-between gap-2">
                <span class="text-stone-500">Nama Muzakki</span>
                <span class="font-semibold text-right">{{ $zakatFitrah->muzakki_name }}</span>
            </div>
            @if ($zakatFitrah->address)
                <div class="flex justify-between gap-2">
                    <span class="text-stone-500">Alamat</span>
                    <span class="text-right">{{ $zakatFitrah->address }}</span>
                </div>
            @endif
            <div class="flex justify-between gap-2">
                <span class="text-stone-500">Jumlah Jiwa</span>
                <span class="font-medium">{{ $zakatFitrah->people_count }} Orang</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-stone-500">Bentuk Zakat</span>
                <span class="capitalize">{{ $zakatFitrah->type }}</span>
            </div>
            <div class="flex justify-between gap-2 pt-2 border-t border-stone-200 text-base font-bold">
                <span>Total Zakat</span>
                <span class="tabular-nums">
                    @if ($zakatFitrah->type === 'beras')
                        {{ rtrim(rtrim(number_format($zakatFitrah->rice_kg, 2, ',', '.'), '0'), ',') }} Kg Beras
                    @else
                        Rp {{ number_format($zakatFitrah->money_amount, 0, ',', '.') }}
                    @endif
                </span>
            </div>
            @if ($zakatFitrah->notes)
                <div class="pt-1 text-xs text-stone-600">
                    Catatan: {{ $zakatFitrah->notes }}
                </div>
            @endif
        </div>

        <p class="text-center text-xs text-stone-600 italic leading-relaxed mb-6">
            "Semoga Allah memberikan pahala atas apa yang engkau berikan, memberkahi harta yang tersisa, dan menjadikannya penyuci bagimu."
        </p>

        <div class="grid grid-cols-2 gap-4 text-center text-xs pt-2">
            <div>
                <p class="text-stone-500 mb-12">Muzakki</p>
                <p class="font-medium border-t border-stone-300 pt-1">{{ $zakatFitrah->muzakki_name }}</p>
            </div>
            <div>
                <p class="text-stone-500 mb-12">Amil Zakat</p>
                <p class="font-medium border-t border-stone-300 pt-1">{{ $zakatFitrah->user?->name ?? 'Pengurus' }}</p>
            </div>
        </div>
    </div>

</body>
</html>
