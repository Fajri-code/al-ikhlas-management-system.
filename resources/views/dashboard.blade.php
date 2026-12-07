@extends('layouts.admin')

@section('title', 'Ringkasan')

@section('content')
    @include('admin.partials.header-card', [
        'title' => 'Ringkasan Kas Masjid',
        'subtitle' => 'Pantau posisi saldo dan aktivitas kas terbaru.',
        'action' => '<a href="' . route('transactions.create') . '" class="inline-flex items-center justify-center px-4 py-2 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-medium rounded-lg transition">+ Catat Transaksi</a>',
    ])

    {{-- 3 Kartu Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="relative bg-white/95 border border-emerald-900/15 rounded-xl p-5 shadow-sm overflow-hidden">
            @include('admin.partials.card-floral')
            <div class="relative z-10">
                <p class="text-xs font-medium uppercase tracking-wide text-stone-500">Saldo Kas Saat Ini</p>
                <p class="text-2xl font-bold text-stone-900 mt-1.5 tabular-nums">
                    Rp {{ number_format($balance, 0, ',', '.') }}
                </p>
                <p class="text-xs text-stone-400 mt-2">Total akumulasi kas bersih</p>
            </div>
        </div>

        <div class="relative bg-white/95 border border-emerald-900/15 rounded-xl p-5 shadow-sm overflow-hidden">
            @include('admin.partials.card-floral')
            <div class="relative z-10">
                <p class="text-xs font-medium uppercase tracking-wide text-stone-500">Total Pemasukan</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1.5 tabular-nums">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </p>
                <p class="text-xs text-stone-500 mt-2 tabular-nums">
                    Bulan ini: Rp {{ number_format($monthlyIncome, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="relative bg-white/95 border border-emerald-900/15 rounded-xl p-5 shadow-sm overflow-hidden">
            @include('admin.partials.card-floral')
            <div class="relative z-10">
                <p class="text-xs font-medium uppercase tracking-wide text-stone-500">Total Pengeluaran</p>
                <p class="text-2xl font-bold text-red-700 mt-1.5 tabular-nums">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </p>
                <p class="text-xs text-stone-500 mt-2 tabular-nums">
                    Bulan ini: Rp {{ number_format($monthlyExpense, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Transaksi Terbaru --}}
    <div class="bg-white/95 border border-emerald-900/15 border-t-2 border-t-emerald-800/60 rounded-xl shadow-sm overflow-hidden">
        <div class="relative px-5 py-4 border-b border-stone-200 flex items-center justify-between overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-900 text-sm">Transaksi Terbaru</h2>
            <a href="{{ route('transactions.index') }}" class="relative z-10 text-xs font-medium text-emerald-700 hover:underline">
                Lihat semua →
            </a>
        </div>

        @if ($recentTransactions->isEmpty())
            <div class="p-8 text-center text-sm text-stone-500">
                Belum ada transaksi tercatat.
            </div>
        @else
            {{-- Tampilan HP (Card List) --}}
            <div class="divide-y divide-stone-200/80 md:hidden">
                @foreach ($recentTransactions as $trx)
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

            {{-- Tampilan Desktop (Tabel) --}}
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
                        @foreach ($recentTransactions as $trx)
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
        @endif
    </div>
@endsection
