@extends('layouts.admin')

@section('title', 'Zakat Fitrah')

@section('content')
    @include('admin.partials.header-card', [
        'title' => 'Zakat Fitrah',
        'subtitle' => 'Pencatatan penerimaan, penyaluran, dan cetak struk zakat fitrah.',
        'action' => '<a href="' . route('zakat-fitrah.create') . '" class="inline-flex items-center justify-center px-4 py-2 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-medium rounded-lg transition">+ Terima Zakat</a>',
    ])

    {{-- Tombol Cetak Struk Cepat setelah input --}}
    @if (session('print_receipt_id'))
        <div class="mb-5 p-4 rounded-md bg-stone-900 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <span class="text-sm">Struk zakat sudah siap dicetak untuk muzakki.</span>
            <a href="{{ route('zakat-fitrah.receipt', session('print_receipt_id')) }}" target="_blank"
               class="inline-flex items-center justify-center px-4 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold rounded">
                Cetak Struk Sekarang →
            </a>
        </div>
    @endif

    {{-- Ringkasan Zakat --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
        <div class="relative bg-white/95 border border-emerald-900/15 rounded-xl p-4 shadow-sm overflow-hidden">
            @include('admin.partials.card-floral')
            <div class="relative z-10">
                <p class="text-xs text-stone-500">Total Muzakki</p>
                <p class="text-xl font-bold text-stone-900 tabular-nums mt-1">{{ number_format($totalMuzakki, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="relative bg-white/95 border border-emerald-900/15 rounded-xl p-4 shadow-sm overflow-hidden">
            @include('admin.partials.card-floral')
            <div class="relative z-10">
                <p class="text-xs text-stone-500">Total Jiwa</p>
                <p class="text-xl font-bold text-stone-900 tabular-nums mt-1">{{ number_format($totalPeople, 0, ',', '.') }} Jiwa</p>
            </div>
        </div>
        <div class="relative bg-white/95 border border-emerald-900/15 rounded-xl p-4 shadow-sm overflow-hidden">
            @include('admin.partials.card-floral')
            <div class="relative z-10">
                <p class="text-xs text-stone-500">Beras Terkumpul</p>
                <p class="text-xl font-bold text-emerald-700 tabular-nums mt-1">{{ rtrim(rtrim(number_format($totalRiceKg, 2, ',', '.'), '0'), ',') }} Kg</p>
            </div>
        </div>
        <div class="relative bg-white/95 border border-emerald-900/15 rounded-xl p-4 shadow-sm overflow-hidden">
            @include('admin.partials.card-floral')
            <div class="relative z-10">
                <p class="text-xs text-stone-500">Uang Terkumpul</p>
                <p class="text-xl font-bold text-emerald-700 tabular-nums mt-1">Rp {{ number_format($totalMoney, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('zakat-fitrah.index') }}" class="bg-white border border-stone-200 rounded-lg p-4 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label for="cari" class="block text-xs font-medium text-stone-600 mb-1">Cari Muzakki / No. Struk</label>
                <input type="text" name="cari" id="cari" value="{{ request('cari') }}" placeholder="Nama atau ZF-..."
                       class="w-full px-3 py-1.5 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
            </div>

            <div>
                <label for="tahun" class="block text-xs font-medium text-stone-600 mb-1">Tahun</label>
                <select name="tahun" id="tahun" class="w-full px-3 py-1.5 text-sm border border-stone-300 rounded-md bg-white">
                    <option value="all" {{ $year === 'all' ? 'selected' : '' }}>Semua Tahun</option>
                    @foreach (range(now()->year + 1, now()->year - 4) as $y)
                        <option value="{{ $y }}" {{ (string) $year === (string) $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="bentuk" class="block text-xs font-medium text-stone-600 mb-1">Bentuk</label>
                <select name="bentuk" id="bentuk" class="w-full px-3 py-1.5 text-sm border border-stone-300 rounded-md bg-white">
                    <option value="">Semua</option>
                    <option value="beras" {{ request('bentuk') === 'beras' ? 'selected' : '' }}>Beras</option>
                    <option value="uang" {{ request('bentuk') === 'uang' ? 'selected' : '' }}>Uang</option>
                </select>
            </div>

            <div>
                <label for="status" class="block text-xs font-medium text-stone-600 mb-1">Status</label>
                <select name="status" id="status" class="w-full px-3 py-1.5 text-sm border border-stone-300 rounded-md bg-white">
                    <option value="">Semua Status</option>
                    <option value="terkumpul" {{ request('status') === 'terkumpul' ? 'selected' : '' }}>Terkumpul</option>
                    <option value="disalurkan" {{ request('status') === 'disalurkan' ? 'selected' : '' }}>Disalurkan</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-3 py-1.5 bg-stone-800 hover:bg-stone-900 text-white text-sm font-medium rounded-md cursor-pointer">
                    Filter
                </button>
                <a href="{{ route('zakat-fitrah.index') }}" class="px-3 py-1.5 border border-stone-300 text-stone-600 hover:bg-stone-100 text-sm rounded-md">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Daftar Data --}}
    <div class="bg-white/95 border border-emerald-900/15 border-t-2 border-t-emerald-800/60 rounded-xl shadow-sm overflow-hidden">
        <div class="relative px-5 py-3.5 border-b border-stone-200 overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-900 text-sm">Daftar Penerimaan Zakat Fitrah</h2>
        </div>
        @if ($records->isEmpty())
            <div class="p-8 text-center text-sm text-stone-500">
                Belum ada data zakat fitrah pada periode ini.
            </div>
        @else
            {{-- Tampilan HP --}}
            <div class="divide-y divide-stone-100 md:hidden">
                @foreach ($records as $item)
                    <div class="p-4 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-xs font-mono text-stone-500">{{ $item->receipt_number }}</p>
                                <p class="text-sm font-semibold text-stone-900">{{ $item->muzakki_name }}</p>
                                <p class="text-xs text-stone-500">
                                    {{ $item->paid_at->format('d M Y') }} • {{ $item->people_count }} Jiwa
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-bold text-emerald-700 tabular-nums">
                                    @if ($item->type === 'beras')
                                        {{ rtrim(rtrim(number_format($item->rice_kg, 2, ',', '.'), '0'), ',') }} Kg
                                    @else
                                        Rp {{ number_format($item->money_amount, 0, ',', '.') }}
                                    @endif
                                </p>
                                <span class="inline-block mt-1 px-2 py-0.5 text-[11px] rounded {{ $item->status === 'disalurkan' ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-1.5 pt-1">
                            <a href="{{ route('zakat-fitrah.receipt', $item) }}" target="_blank"
                               class="px-2.5 py-1 text-xs font-medium text-emerald-800 bg-emerald-50 hover:bg-emerald-100 rounded mr-auto">
                                Struk
                            </a>
                            <form action="{{ route('zakat-fitrah.toggle-status', $item) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-2.5 py-1 text-xs font-medium text-stone-700 bg-stone-100 hover:bg-stone-200 rounded cursor-pointer">
                                    {{ $item->status === 'terkumpul' ? 'Tandai Salur' : 'Batal Salur' }}
                                </button>
                            </form>
                            <a href="{{ route('zakat-fitrah.edit', $item) }}"
                               class="px-2.5 py-1 text-xs font-medium text-stone-700 bg-stone-100 hover:bg-stone-200 rounded">
                                Edit
                            </a>
                            <form action="{{ route('zakat-fitrah.destroy', $item) }}" method="POST"
                                  onsubmit="return confirm('Hapus data zakat {{ $item->muzakki_name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tampilan Desktop --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#FAF8F2] text-stone-600 text-xs uppercase border-b border-emerald-900/15">
                        <tr>
                            <th class="px-5 py-3 font-medium">No. Struk</th>
                            <th class="px-5 py-3 font-medium">Tanggal</th>
                            <th class="px-5 py-3 font-medium">Muzakki</th>
                            <th class="px-5 py-3 font-medium">Jiwa</th>
                            <th class="px-5 py-3 font-medium text-right">Jumlah Zakat</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($records as $item)
                            <tr class="hover:bg-stone-50/70">
                                <td class="px-5 py-3 font-mono text-xs text-stone-600 whitespace-nowrap">{{ $item->receipt_number }}</td>
                                <td class="px-5 py-3 text-stone-600 whitespace-nowrap">{{ $item->paid_at->format('d/m/Y') }}</td>
                                <td class="px-5 py-3">
                                    <p class="font-medium text-stone-900">{{ $item->muzakki_name }}</p>
                                    @if ($item->notes)
                                        <p class="text-xs text-stone-400">{{ $item->notes }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">{{ $item->people_count }}</td>
                                <td class="px-5 py-3 text-right font-semibold tabular-nums whitespace-nowrap text-emerald-700">
                                    @if ($item->type === 'beras')
                                        {{ rtrim(rtrim(number_format($item->rice_kg, 2, ',', '.'), '0'), ',') }} Kg Beras
                                    @else
                                        Rp {{ number_format($item->money_amount, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <form action="{{ route('zakat-fitrah.toggle-status', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" title="Klik untuk ubah status"
                                                class="px-2 py-0.5 text-xs rounded cursor-pointer {{ $item->status === 'disalurkan' ? 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                                            {{ ucfirst($item->status) }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('zakat-fitrah.receipt', $item) }}" target="_blank"
                                           class="px-2.5 py-1 text-xs font-medium text-emerald-800 bg-emerald-50 hover:bg-emerald-100 rounded">
                                            Cetak Struk
                                        </a>
                                        <a href="{{ route('zakat-fitrah.edit', $item) }}"
                                           class="px-2.5 py-1 text-xs font-medium text-stone-700 bg-stone-100 hover:bg-stone-200 rounded">
                                            Edit
                                        </a>
                                        <form action="{{ route('zakat-fitrah.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Hapus data zakat {{ $item->muzakki_name }}?')">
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

            @if ($records->hasPages())
                <div class="px-5 py-3 border-t border-stone-200 bg-stone-50/60">
                    {{ $records->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
