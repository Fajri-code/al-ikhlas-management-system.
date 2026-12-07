@extends('layouts.admin')

@section('title', 'Verifikasi Infaq')

@section('content')
    @include('admin.partials.header-card', [
        'title' => 'Verifikasi Konfirmasi Infaq',
        'subtitle' => 'Periksa mutasi rekening terlebih dahulu sebelum menyetujui bukti transfer masuk ke kas.',
    ])

    {{-- Tab Status --}}
    <div class="flex flex-wrap gap-2 mb-5">
        @php
            $tabs = [
                'pending' => 'Menunggu (' . $pendingCount . ')',
                'approved' => 'Diterima',
                'rejected' => 'Ditolak',
                'all' => 'Semua',
            ];
        @endphp
        @foreach ($tabs as $key => $label)
            <a href="{{ route('infaq.index', ['status' => $key]) }}"
               class="px-3.5 py-1.5 text-xs font-medium rounded-lg border transition {{ $status === $key ? 'bg-emerald-800 text-white border-emerald-800' : 'bg-white text-stone-700 border-stone-200 hover:bg-stone-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white/95 border border-emerald-900/15 border-t-2 border-t-emerald-800/60 rounded-xl shadow-sm overflow-hidden">
        <div class="relative px-5 py-3.5 border-b border-stone-200 overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-900 text-sm">Daftar Bukti Transfer Jamaah</h2>
        </div>

        @if ($confirmations->isEmpty())
            <div class="p-8 text-center text-sm text-stone-500">
                Tidak ada data konfirmasi transfer pada status ini.
            </div>
        @else
            {{-- Tampilan HP --}}
            <div class="divide-y divide-stone-200/80 md:hidden">
                @foreach ($confirmations as $item)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 text-[11px] font-medium rounded {{ $item->status === 'approved' ? 'bg-emerald-50 text-emerald-800' : ($item->status === 'rejected' ? 'bg-red-50 text-red-800' : 'bg-amber-50 text-amber-800') }}">
                                {{ $item->status === 'approved' ? 'Diterima' : ($item->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                            </span>
                            <span class="text-xs text-stone-400">
                                {{ $item->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>

                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-stone-900">{{ $item->donor_name }}</p>
                                <p class="text-xs text-stone-500">
                                    {{ $item->category?->name ?? 'Infaq Umum' }}
                                    @if ($item->notes)
                                        • {{ $item->notes }}
                                    @endif
                                </p>
                            </div>
                            <span class="text-base font-bold text-emerald-700 tabular-nums shrink-0">
                                Rp {{ number_format($item->amount, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-stone-100">
                            <a href="{{ route('infaq.proof', $item) }}" target="_blank"
                               class="px-2.5 py-1 text-xs font-medium text-emerald-800 bg-emerald-50 hover:bg-emerald-100 rounded">
                                Lihat Bukti TF
                            </a>

                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($item->status === 'pending')
                                    <form action="{{ route('infaq.approve', $item) }}" method="POST"
                                          onsubmit="return confirm('Pastikan dana Rp {{ number_format($item->amount, 0, ',', '.') }} sudah masuk di mutasi rekening. Setujui sekarang?')">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 text-xs font-medium text-white bg-emerald-700 hover:bg-emerald-800 rounded cursor-pointer">
                                            Terima
                                        </button>
                                    </form>
                                    <form action="{{ route('infaq.reject', $item) }}" method="POST"
                                          onsubmit="return confirm('Tolak konfirmasi ini?')">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('infaq.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Hapus riwayat konfirmasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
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
                            <th class="px-5 py-3 font-medium">Waktu Kirim</th>
                            <th class="px-5 py-3 font-medium">Pengirim</th>
                            <th class="px-5 py-3 font-medium">Pos / Catatan</th>
                            <th class="px-5 py-3 font-medium text-right">Nominal</th>
                            <th class="px-5 py-3 font-medium">Bukti</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($confirmations as $item)
                            <tr class="hover:bg-stone-50/70">
                                <td class="px-5 py-3 text-xs text-stone-500 whitespace-nowrap">
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-5 py-3 font-medium text-stone-900">{{ $item->donor_name }}</td>
                                <td class="px-5 py-3">
                                    <p class="text-xs font-medium text-stone-700">{{ $item->category?->name ?? 'Infaq Umum' }}</p>
                                    @if ($item->notes)
                                        <p class="text-xs text-stone-400">{{ $item->notes }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right font-semibold tabular-nums whitespace-nowrap text-emerald-700">
                                    Rp {{ number_format($item->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <a href="{{ route('infaq.proof', $item) }}" target="_blank"
                                       class="text-xs font-medium text-emerald-700 hover:underline">
                                        Lihat Bukti
                                    </a>
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 text-xs rounded {{ $item->status === 'approved' ? 'bg-emerald-50 text-emerald-800' : ($item->status === 'rejected' ? 'bg-red-50 text-red-800' : 'bg-amber-50 text-amber-800') }}">
                                        {{ $item->status === 'approved' ? 'Diterima' : ($item->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    @if ($item->status === 'pending')
                                        <div class="inline-flex items-center gap-1.5">
                                            <form action="{{ route('infaq.approve', $item) }}" method="POST"
                                                  onsubmit="return confirm('Pastikan dana Rp {{ number_format($item->amount, 0, ',', '.') }} sudah masuk di mutasi rekening. Setujui sekarang?')">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 text-xs font-medium text-white bg-emerald-700 hover:bg-emerald-800 rounded cursor-pointer">
                                                    Terima
                                                </button>
                                            </form>
                                            <form action="{{ route('infaq.reject', $item) }}" method="POST"
                                                  onsubmit="return confirm('Tolak konfirmasi ini?')">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded cursor-pointer">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <form action="{{ route('infaq.destroy', $item) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Hapus riwayat konfirmasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($confirmations->hasPages())
                <div class="px-5 py-3 border-t border-stone-200 bg-stone-50/60">
                    {{ $confirmations->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
