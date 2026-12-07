@if ($errors->any())
    <div class="mb-4 p-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $selectedType = old('type', $transaction->type ?? 'income');
    $selectedCategory = old('category_id', $transaction->category_id ?? '');
    $selectedDate = old('transaction_date', isset($transaction) ? $transaction->transaction_date->format('Y-m-d') : now()->format('Y-m-d'));
@endphp

<div class="space-y-4">
    <div>
        <label class="block text-xs font-medium text-stone-700 mb-1.5">Jenis Transaksi</label>
        <div class="grid grid-cols-2 gap-3">
            <label class="flex items-center gap-2 p-3 border rounded-md cursor-pointer has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60 border-stone-300">
                <input type="radio" name="type" value="income" {{ $selectedType === 'income' ? 'checked' : '' }} onchange="filterCategoriesByType()" class="accent-emerald-700">
                <span class="text-sm font-medium text-stone-800">Pemasukan</span>
            </label>
            <label class="flex items-center gap-2 p-3 border rounded-md cursor-pointer has-[:checked]:border-red-600 has-[:checked]:bg-red-50/60 border-stone-300">
                <input type="radio" name="type" value="expense" {{ $selectedType === 'expense' ? 'checked' : '' }} onchange="filterCategoriesByType()" class="accent-red-700">
                <span class="text-sm font-medium text-stone-800">Pengeluaran</span>
            </label>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="category_id" class="block text-xs font-medium text-stone-700 mb-1">Kategori</label>
            <select name="category_id" id="category_id" required
                    class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-white">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                            data-type="{{ $category->type }}"
                            {{ (string) $selectedCategory === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="transaction_date" class="block text-xs font-medium text-stone-700 mb-1">Tanggal</label>
            <input type="date" name="transaction_date" id="transaction_date" value="{{ $selectedDate }}" required
                   class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
        </div>
    </div>

    <div>
        <label for="amount" class="block text-xs font-medium text-stone-700 mb-1">Nominal (Rp)</label>
        <input type="number" name="amount" id="amount" min="1" step="1"
               value="{{ old('amount', $transaction->amount ?? '') }}" required
               placeholder="Contoh: 500000"
               class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600 tabular-nums">
        <p class="text-xs text-stone-400 mt-1">Masukkan angka saja tanpa titik atau koma.</p>
    </div>

    <div>
        <label for="description" class="block text-xs font-medium text-stone-700 mb-1">Keterangan</label>
        <input type="text" name="description" id="description" maxlength="255"
               value="{{ old('description', $transaction->description ?? '') }}" required
               placeholder="Contoh: Infaq Sholat Jumat Pekan 2"
               class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
    </div>

    <div>
        <label for="receipt" class="block text-xs font-medium text-stone-700 mb-1">Foto Bukti / Nota (Opsional)</label>
        <input type="file" name="receipt" id="receipt" accept=".jpg,.jpeg,.png,.webp"
               class="w-full text-sm text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-stone-300 file:text-xs file:font-medium file:bg-stone-50 file:text-stone-700 hover:file:bg-stone-100">
        <p class="text-xs text-stone-400 mt-1">Format JPG, PNG, atau WEBP maksimal 2 MB.</p>

        @if (!empty($transaction?->receipt_path))
            <div class="mt-2.5 p-3 bg-stone-50 border border-stone-200 rounded-md flex items-center justify-between gap-3">
                <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank"
                   class="text-xs font-medium text-emerald-700 hover:underline">
                    Lihat bukti nota saat ini →
                </a>
                <label class="inline-flex items-center gap-1.5 text-xs text-red-700 cursor-pointer">
                    <input type="checkbox" name="remove_receipt" value="1" class="accent-red-700">
                    Hapus bukti
                </label>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function filterCategoriesByType() {
        const selectedRadio = document.querySelector('input[name="type"]:checked');
        const activeType = selectedRadio ? selectedRadio.value : 'income';
        const select = document.getElementById('category_id');
        let currentValid = false;

        Array.from(select.options).forEach(option => {
            if (!option.value) return;
            const matches = option.dataset.type === activeType;
            option.hidden = !matches;
            option.disabled = !matches;
            if (option.selected && matches) {
                currentValid = true;
            }
        });

        if (!currentValid) {
            select.value = '';
        }
    }

    document.addEventListener('DOMContentLoaded', filterCategoriesByType);
</script>
@endpush
