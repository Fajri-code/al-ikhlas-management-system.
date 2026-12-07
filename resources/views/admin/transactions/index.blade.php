@extends('layouts.admin')

@section('title', 'Transaksi Kas')

@section('content')
    @include('admin.partials.header-card', [
        'title' => 'Transaksi Kas',
        'subtitle' => 'Catat dan kelola seluruh pemasukan serta pengeluaran masjid.',
        'action' => '<a href="' . route('transactions.create') . '" class="inline-flex items-center justify-center px-4 py-2 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-medium rounded-lg transition">+ Catat Transaksi</a>',
    ])

    {{-- Filter --}}
    <form method="GET" action="{{ route('transactions.index') }}" class="bg-white border border-stone-200 rounded-lg p-4 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label for="cari" class="block text-xs font-medium text-stone-600 mb-1">Cari Keterangan</label>
                <input type="text" name="cari" id="cari" value="{{ request('cari') }}" placeholder="Kata kunci..."
                       class="w-full px-3 py-1.5 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
            </div>

            <div>
                <label for="jenis" class="block text-xs font-medium text-stone-600 mb-1">Jenis</label>
                <select name="jenis" id="jenis" class="w-full px-3 py-1.5 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    <option value="">Semua Jenis</option>
                    <option value="income" {{ request('jenis') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="expense" {{ request('jenis') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
            </div>

            <div>
                <label for="bulan" class="block text-xs font-medium text-stone-600 mb-1">Bulan</label>
                <select name="bulan" id="bulan" class="w-full px-3 py-1.5 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    <option value="">Semua Bulan</option>
                    @foreach (range(1, 12) as $m)
                        <option value="{{ $m }}" {{ (string) request('bulan') === (string) $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tahun" class="block text-xs font-medium text-stone-600 mb-1">Tahun</label>
                <select name="tahun" id="tahun" class="w-full px-3 py-1.5 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    <option value="">Semua Tahun</option>
                    @foreach (range(now()->year, now()->year - 5) as $y)
                        <option value="{{ $y }}" {{ (string) request('tahun') === (string) $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-3 py-1.5 bg-stone-800 hover:bg-stone-900 text-white text-sm font-medium rounded-md cursor-pointer">
                    Filter
                </button>
                <a href="{{ route('transactions.index') }}" class="px-3 py-1.5 border border-stone-300 text-stone-600 hover:bg-stone-100 text-sm rounded-md">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Ringkasan Hasil Filter --}}
    <div class="grid grid-cols-2 gap-3 mb-5">
        <div class="relative bg-white/95 border border-emerald-900/15 rounded-xl px-4 py-3.5 shadow-sm overflow-hidden">
            @include('admin.partials.card-floral')
            <div class="relative z-10">
                <p class="text-xs text-stone-500">Pemasukan (sesuai filter)</p>
                <p class="text-base sm:text-lg font-bold text-emerald-700 tabular-nums mt-0.5">
                    Rp {{ number_format($filteredIncome, 0, ',', '.') }}
                </p>
            </div>
        </div>
        <div class="relative bg-white/95 border border-emerald-900/15 rounded-xl px-4 py-3.5 shadow-sm overflow-hidden">
            @include('admin.partials.card-floral')
            <div class="relative z-10">
                <p class="text-xs text-stone-500">Pengeluaran (sesuai filter)</p>
                <p class="text-base sm:text-lg font-bold text-red-700 tabular-nums mt-0.5">
                    Rp {{ number_format($filteredExpense, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Daftar Transaksi --}}
    <div class="bg-white/95 border border-emerald-900/15 border-t-2 border-t-emerald-800/60 rounded-xl shadow-sm overflow-hidden">
        <div class="relative px-5 py-3.5 border-b border-stone-200 overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-900 text-sm">Daftar Transaksi Kas</h2>
        </div>
        @if ($transactions->isEmpty())
            <div class="p-8 text-center text-sm text-stone-500">
                Tidak ada data transaksi yang sesuai.
            </div>
        @else
            {{-- Tampilan HP --}}
            <div class="divide-y divide-stone-200/80 md:hidden">
                @foreach ($transactions as $trx)
                    <div class="p-4 space-y-2.5">
                        {{-- Baris 1: Badge Kategori + Tanggal --}}
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-block px-2 py-0.5 text-[11px] font-medium rounded {{ $trx->type === 'income' ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-800' }}">
                                {{ $trx->category->name }}
                            </span>
                            <span class="text-xs text-stone-400 whitespace-nowrap">
                                {{ $trx->transaction_date->locale('id')->translatedFormat('d M Y') }}
                            </span>
                        </div>

                        {{-- Baris 2: Keterangan + Nominal --}}
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-sm font-medium text-stone-900 leading-snug">{{ $trx->description }}</p>
                            <span class="text-base font-bold tabular-nums shrink-0 {{ $trx->type === 'income' ? 'text-emerald-700' : 'text-red-700' }}">
                                {{ $trx->type === 'income' ? '+' : '-' }}Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- Baris 3: Pencatat + Tombol Aksi --}}
                        <div class="flex items-center justify-between gap-2 pt-2 border-t border-stone-100">
                            <span class="text-[11px] text-stone-400 truncate">
                                Oleh: {{ $trx->user?->name ?? 'Sistem' }}
                            </span>
                            <div class="flex items-center gap-1.5 shrink-0">
                                @if ($trx->receipt_path)
                                    <a href="{{ route('transactions.receipt', $trx) }}" target="_blank"
                                       class="px-2.5 py-1 text-xs font-medium text-emerald-800 bg-emerald-50 hover:bg-emerald-100 rounded">
                                        Nota
                                    </a>
                                @endif
                                <a href="{{ route('transactions.edit', $trx) }}"
                                   class="px-2.5 py-1 text-xs font-medium text-stone-700 bg-stone-100 hover:bg-stone-200 rounded">
                                    Edit
                                </a>
                                <form action="{{ route('transactions.destroy', $trx) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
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
                            <th class="px-5 py-3 font-medium">Pencatat</th>
                            <th class="px-5 py-3 font-medium">Nota</th>
                            <th class="px-5 py-3 font-medium text-right">Nominal</th>
                            <th class="px-5 py-3 font-medium text-right">Aksi</th>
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
                                <td class="px-5 py-3 text-stone-500 text-xs whitespace-nowrap">{{ $trx->user?->name ?? 'Sistem' }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    @if ($trx->receipt_path)
                                        <a href="{{ route('transactions.receipt', $trx) }}" target="_blank"
                                           class="text-xs font-medium text-emerald-700 hover:underline">
                                            Lihat
                                        </a>
                                    @else
                                        <span class="text-xs text-stone-300">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right font-semibold tabular-nums whitespace-nowrap {{ $trx->type === 'income' ? 'text-emerald-700' : 'text-red-700' }}">
                                    {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('transactions.edit', $trx) }}"
                                           class="px-2.5 py-1 text-xs font-medium text-stone-700 bg-stone-100 hover:bg-stone-200 rounded">
                                            Edit
                                        </a>
                                        <form action="{{ route('transactions.destroy', $trx) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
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
    </div>
@endsection
