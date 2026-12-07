@extends('layouts.admin')

@section('title', 'Edit Zakat Fitrah')

@section('content')
    @include('admin.partials.header-card', [
        'title' => 'Edit Data Zakat (' . $zakatFitrah->receipt_number . ')',
        'subtitle' => 'Perbarui data muzakki, takaran, atau status penyaluran zakat.',
        'action' => '<a href="' . route('zakat-fitrah.index') . '" class="inline-flex items-center justify-center px-4 py-2 bg-white border border-stone-300 text-stone-700 hover:bg-stone-100 text-sm font-medium rounded-lg transition">← Kembali</a>',
    ])

    <div class="relative bg-white/95 border border-emerald-900/15 border-t-2 border-t-emerald-800/60 rounded-xl p-5 sm:p-6 shadow-sm overflow-hidden">
        @include('admin.partials.card-floral')

        <form action="{{ route('zakat-fitrah.update', $zakatFitrah) }}" method="POST" class="relative z-10">
            @csrf
            @method('PUT')
            @include('admin.zakat._form')

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-stone-100">
                <a href="{{ route('zakat-fitrah.index') }}" class="px-4 py-2 text-sm text-stone-600 hover:bg-stone-100 rounded-lg">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-medium rounded-lg transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
