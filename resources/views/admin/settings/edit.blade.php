@extends('layouts.admin')

@section('title', 'Pengaturan Masjid')

@section('content')
    @include('admin.partials.header-card', [
        'title' => 'Pengaturan Masjid',
        'subtitle' => 'Ubah identitas masjid, kota jadwal sholat, dan rekening donasi yang tampil di halaman publik.',
    ])

    @if ($errors->any())
        <div class="mb-5 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Satu Card Terpadu: Identitas Masjid + Rekening Infaq --}}
    <form action="{{ route('settings.update') }}" method="POST"
          class="relative bg-white/95 border border-emerald-900/15 border-t-2 border-t-emerald-800/60 rounded-xl shadow-sm overflow-hidden">
        @csrf
        @method('PUT')
        @include('admin.partials.card-floral')

        {{-- Bagian 1: Identitas Masjid & Jadwal Sholat --}}
        <div class="relative px-5 py-4 border-b border-stone-200 overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-900 text-sm">Identitas Masjid & Jadwal Sholat</h2>
        </div>

        <div class="relative z-10 p-5 sm:p-6 border-b border-stone-200 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="mosque_name" class="block text-xs font-medium text-stone-700 mb-1">Nama Masjid</label>
                    <input type="text" name="mosque_name" id="mosque_name" required maxlength="120"
                           value="{{ old('mosque_name', $settings['mosque_name']) }}"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="prayer_city" class="block text-xs font-medium text-stone-700 mb-1">Kota Jadwal Sholat</label>
                    <input type="text" name="prayer_city" id="prayer_city" required maxlength="80"
                           value="{{ old('prayer_city', $settings['prayer_city']) }}"
                           placeholder="Contoh: Jakarta, Bandung, Surabaya"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    <p class="text-xs text-stone-400 mt-1">Digunakan untuk mengambil jadwal sholat otomatis di halaman publik.</p>
                </div>
            </div>

            <div>
                <label for="mosque_address" class="block text-xs font-medium text-stone-700 mb-1">Alamat Masjid</label>
                <input type="text" name="mosque_address" id="mosque_address" required maxlength="255"
                       value="{{ old('mosque_address', $settings['mosque_address']) }}"
                       class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
            </div>
        </div>

        {{-- Bagian 2: Rekening Infaq & Donasi Resmi --}}
        <div class="relative px-5 py-4 border-b border-stone-200 bg-[#FAF8F2] overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-900 text-sm">Rekening Infaq & Donasi Resmi</h2>
        </div>

        <div class="relative z-10 p-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="bank_name" class="block text-xs font-medium text-stone-700 mb-1">Nama Bank</label>
                    <input type="text" name="bank_name" id="bank_name" required maxlength="100"
                           value="{{ old('bank_name', $settings['bank_name']) }}"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="bank_account" class="block text-xs font-medium text-stone-700 mb-1">Nomor Rekening</label>
                    <input type="text" name="bank_account" id="bank_account" required maxlength="60"
                           value="{{ old('bank_account', $settings['bank_account']) }}"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600 tabular-nums">
                </div>

                <div>
                    <label for="bank_holder" class="block text-xs font-medium text-stone-700 mb-1">Atas Nama</label>
                    <input type="text" name="bank_holder" id="bank_holder" required maxlength="120"
                           value="{{ old('bank_holder', $settings['bank_holder']) }}"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>
            </div>

            <div class="mt-4">
                <label for="treasurer_whatsapp" class="block text-xs font-medium text-stone-700 mb-1">No. WhatsApp Bendahara (Konfirmasi Infaq)</label>
                <input type="text" name="treasurer_whatsapp" id="treasurer_whatsapp" maxlength="25"
                       value="{{ old('treasurer_whatsapp', $settings['treasurer_whatsapp'] ?? '') }}"
                       placeholder="Contoh: 081234567890"
                       class="w-full sm:max-w-sm px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600 tabular-nums">
                <p class="text-xs text-stone-400 mt-1">Tombol konfirmasi transfer via WhatsApp akan otomatis muncul di halaman publik.</p>
            </div>

            <div class="mt-5 pt-4 border-t border-stone-100 flex justify-end">
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-medium rounded-lg transition cursor-pointer">
                    Simpan Pengaturan
                </button>
            </div>
        </div>
    </form>
@endsection
