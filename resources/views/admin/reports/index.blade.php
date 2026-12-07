@extends('layouts.admin')

@section('title', 'Laporan Cetak')

@section('content')
    <div class="no-print">
        @include('admin.partials.header-card', [
            'title' => 'Laporan Keuangan Masjid',
            'subtitle' => 'Pilih periode laporan lalu cetak atau export ke Excel (CSV).',
            'action' => '<div class="flex flex-wrap gap-2"><a href="' . route('reports.export-csv', ['bulan' => $month, 'tahun' => $year]) . '" class="inline-flex items-center justify-center px-4 py-2 bg-white border border-emerald-800/30 text-emerald-900 hover:bg-emerald-50 text-sm font-medium rounded-lg transition">Export CSV</a><button type="button" onclick="window.print()" class="inline-flex items-center justify-center px-4 py-2 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-medium rounded-lg transition cursor-pointer">Cetak Laporan</button></div>',
        ])
    </div>

    {{-- Filter Periode --}}
    <form method="GET" action="{{ route('reports.index') }}" class="bg-white border border-stone-200 rounded-lg p-4 mb-6 no-print">
        <div class="flex flex-col sm:flex-row gap-3 sm:items-end">
            <div class="flex-1">
                <label for="bulan" class="block text-xs font-medium text-stone-600 mb-1">Bulan</label>
                <select name="bulan" id="bulan" class="w-full px-3 py-1.5 text-sm border border-stone-300 rounded-md bg-white">
                    <option value="all" {{ $month === 'all' ? 'selected' : '' }}>Satu Tahun Penuh</option>
                    @foreach (range(1, 12) as $m)
                        <option value="{{ $m }}" {{ (string) $month === (string) $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="w-full sm:w-40">
                <label for="tahun" class="block text-xs font-medium text-stone-600 mb-1">Tahun</label>
                <select name="tahun" id="tahun" class="w-full px-3 py-1.5 text-sm border border-stone-300 rounded-md bg-white">
                    @foreach (range(now()->year, now()->year - 5) as $y)
                        <option value="{{ $y }}" {{ (int) $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-4 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium rounded-md cursor-pointer">
                Tampilkan
            </button>
        </div>
    </form>

    {{-- Area Cetak --}}
    <div class="bg-white border border-stone-200 rounded-lg p-5 sm:p-8 print:border-0 print:p-0">
        {{-- Kop Laporan --}}
        <div class="border-b-2 border-stone-800 pb-4 mb-6 text-center">
            <h2 class="text-lg font-bold uppercase tracking-wide text-stone-900">Dewan Kemakmuran {{ $settings['mosque_name'] }}</h2>
            <p class="text-xs text-stone-500 mt-0.5">{{ $settings['mosque_address'] }}</p>
            <p class="text-sm text-stone-600 mt-1">
                Laporan Kas Periode:
                <span class="font-semibold text-stone-800">
                    {{ $month === 'all' ? 'Tahun ' . $year : \Carbon\Carbon::create()->month((int) $month)->locale('id')->translatedFormat('F') . ' ' . $year }}
                </span>
            </p>
        </div>

        {{-- Ringkasan Periode --}}
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-6">
            <div class="border border-stone-200 rounded p-3">
                <p class="text-xs text-stone-500">Pemasukan Periode</p>
                <p class="text-sm font-bold text-emerald-700 tabular-nums mt-0.5">Rp {{ number_format($periodIncome, 0, ',', '.') }}</p>
            </div>
            <div class="border border-stone-200 rounded p-3">
                <p class="text-xs text-stone-500">Pengeluaran Periode</p>
                <p class="text-sm font-bold text-red-700 tabular-nums mt-0.5">Rp {{ number_format($periodExpense, 0, ',', '.') }}</p>
            </div>
            <div class="border border-stone-200 rounded p-3">
                <p class="text-xs text-stone-500">Selisih Periode</p>
                <p class="text-sm font-bold text-stone-900 tabular-nums mt-0.5">Rp {{ number_format($periodBalance, 0, ',', '.') }}</p>
            </div>
            <div class="border border-stone-200 rounded p-3 bg-stone-50">
                <p class="text-xs text-stone-500">Saldo Kas Keseluruhan</p>
                <p class="text-sm font-bold text-stone-900 tabular-nums mt-0.5">Rp {{ number_format($totalBalance, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Rekapitulasi per Kategori --}}
        @if ($categorySummary->isNotEmpty())
            <div class="mb-6">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Rekapitulasi per Kategori</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                    @foreach ($categorySummary as $cat)
                        <div class="border border-stone-200 rounded px-3.5 py-2.5 flex items-center justify-between gap-2 bg-stone-50/50">
                            <div>
                                <p class="text-xs font-medium text-stone-800">{{ $cat['name'] }}</p>
                                <p class="text-[11px] text-stone-500">
                                    {{ $cat['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran' }} • {{ $cat['count'] }} transaksi
                                </p>
                            </div>
                            <span class="text-xs font-bold tabular-nums {{ $cat['type'] === 'income' ? 'text-emerald-700' : 'text-red-700' }}">
                                Rp {{ number_format($cat['total'], 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Tabel Rincian --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-y border-stone-300 bg-stone-50 text-xs uppercase text-stone-600">
                        <th class="py-2.5 px-3 font-medium">No</th>
                        <th class="py-2.5 px-3 font-medium">Tanggal</th>
                        <th class="py-2.5 px-3 font-medium">Kategori</th>
                        <th class="py-2.5 px-3 font-medium">Keterangan</th>
                        <th class="py-2.5 px-3 font-medium text-right">Masuk (Rp)</th>
                        <th class="py-2.5 px-3 font-medium text-right">Keluar (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($transactions as $index => $trx)
                        <tr>
                            <td class="py-2 px-3 text-stone-500">{{ $index + 1 }}</td>
                            <td class="py-2 px-3 whitespace-nowrap">{{ $trx->transaction_date->format('d/m/Y') }}</td>
                            <td class="py-2 px-3 whitespace-nowrap">{{ $trx->category->name }}</td>
                            <td class="py-2 px-3">{{ $trx->description }}</td>
                            <td class="py-2 px-3 text-right tabular-nums text-emerald-700">
                                {{ $trx->type === 'income' ? number_format($trx->amount, 0, ',', '.') : '-' }}
                            </td>
                            <td class="py-2 px-3 text-right tabular-nums text-red-700">
                                {{ $trx->type === 'expense' ? number_format($trx->amount, 0, ',', '.') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-stone-500">Tidak ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($transactions->isNotEmpty())
                    <tfoot>
                        <tr class="border-t-2 border-stone-800 font-bold bg-stone-50">
                            <td colspan="4" class="py-2.5 px-3 text-right">Total Periode</td>
                            <td class="py-2.5 px-3 text-right tabular-nums text-emerald-700">{{ number_format($periodIncome, 0, ',', '.') }}</td>
                            <td class="py-2.5 px-3 text-right tabular-nums text-red-700">{{ number_format($periodExpense, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <div class="mt-8 pt-4 text-right text-xs text-stone-500">
            Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB
        </div>
    </div>
@endsection
