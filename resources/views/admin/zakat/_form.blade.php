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
    $selectedType = old('type', $zakatFitrah->type ?? 'beras');
    $selectedStatus = old('status', $zakatFitrah->status ?? 'terkumpul');
    $selectedDate = old('paid_at', isset($zakatFitrah) ? $zakatFitrah->paid_at->format('Y-m-d') : now()->format('Y-m-d'));
    $peopleCount = old('people_count', $zakatFitrah->people_count ?? 1);
@endphp

<div class="space-y-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="muzakki_name" class="block text-xs font-medium text-stone-700 mb-1">Nama Muzakki (Pembayar)</label>
            <input type="text" name="muzakki_name" id="muzakki_name" required maxlength="120"
                   value="{{ old('muzakki_name', $zakatFitrah->muzakki_name ?? '') }}"
                   placeholder="Contoh: Bpk. H. Abdullah"
                   class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
        </div>

        <div>
            <label for="phone" class="block text-xs font-medium text-stone-700 mb-1">No. HP / WhatsApp (Opsional)</label>
            <input type="text" name="phone" id="phone" maxlength="30"
                   value="{{ old('phone', $zakatFitrah->phone ?? '') }}"
                   placeholder="0812xxxxxxxx"
                   class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
        </div>
    </div>

    <div>
        <label for="address" class="block text-xs font-medium text-stone-700 mb-1">Alamat / Blok (Opsional)</label>
        <input type="text" name="address" id="address" maxlength="255"
               value="{{ old('address', $zakatFitrah->address ?? '') }}"
               placeholder="Contoh: Jl. Melati RT 02 / RW 05"
               class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="people_count" class="block text-xs font-medium text-stone-700 mb-1">Jumlah Jiwa</label>
            <input type="number" name="people_count" id="people_count" min="1" max="100" required
                   value="{{ $peopleCount }}" oninput="recalculateZakat()"
                   class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600 tabular-nums">
        </div>

        <div>
            <label for="paid_at" class="block text-xs font-medium text-stone-700 mb-1">Tanggal Bayar</label>
            <input type="date" name="paid_at" id="paid_at" value="{{ $selectedDate }}" required
                   class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
        </div>

        <div>
            <label for="status" class="block text-xs font-medium text-stone-700 mb-1">Status Penyaluran</label>
            <select name="status" id="status" required
                    class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600">
                <option value="terkumpul" {{ $selectedStatus === 'terkumpul' ? 'selected' : '' }}>Terkumpul</option>
                <option value="disalurkan" {{ $selectedStatus === 'disalurkan' ? 'selected' : '' }}>Disalurkan</option>
            </select>
        </div>
    </div>

    <div>
        <label class="block text-xs font-medium text-stone-700 mb-1.5">Bentuk Zakat</label>
        <div class="grid grid-cols-2 gap-3">
            <label class="flex items-center gap-2 p-3 border rounded-md cursor-pointer has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60 border-stone-300">
                <input type="radio" name="type" value="beras" {{ $selectedType === 'beras' ? 'checked' : '' }} onchange="toggleZakatType()" class="accent-emerald-700">
                <span class="text-sm font-medium text-stone-800">Beras (Kg)</span>
            </label>
            <label class="flex items-center gap-2 p-3 border rounded-md cursor-pointer has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60 border-stone-300">
                <input type="radio" name="type" value="uang" {{ $selectedType === 'uang' ? 'checked' : '' }} onchange="toggleZakatType()" class="accent-emerald-700">
                <span class="text-sm font-medium text-stone-800">Uang (Rp)</span>
            </label>
        </div>
    </div>

    {{-- Input Beras --}}
    <div id="field-beras" class="p-4 bg-stone-50 border border-stone-200 rounded-md space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="rice_per_person" class="block text-xs font-medium text-stone-600 mb-1">Takaran per Jiwa (Kg)</label>
                <input type="number" id="rice_per_person" step="0.1" min="1" value="2.5" oninput="recalculateZakat()"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white tabular-nums">
            </div>
            <div>
                <label for="rice_kg" class="block text-xs font-medium text-stone-700 mb-1">Total Beras (Kg)</label>
                <input type="number" name="rice_kg" id="rice_kg" step="0.01" min="0.5"
                       value="{{ old('rice_kg', $zakatFitrah->rice_kg ?? 2.5) }}"
                       class="w-full px-3 py-2 text-sm font-semibold border border-stone-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600 tabular-nums">
            </div>
        </div>
    </div>

    {{-- Input Uang --}}
    <div id="field-uang" class="p-4 bg-stone-50 border border-stone-200 rounded-md space-y-3 hidden">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="money_per_person" class="block text-xs font-medium text-stone-600 mb-1">Nominal per Jiwa (Rp)</label>
                <input type="number" id="money_per_person" step="500" min="1000" value="45000" oninput="recalculateZakat()"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white tabular-nums">
            </div>
            <div>
                <label for="money_amount" class="block text-xs font-medium text-stone-700 mb-1">Total Uang (Rp)</label>
                <input type="number" name="money_amount" id="money_amount" step="1" min="1000"
                       value="{{ old('money_amount', $zakatFitrah->money_amount ?? 45000) }}"
                       class="w-full px-3 py-2 text-sm font-semibold border border-stone-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600 tabular-nums">
            </div>
        </div>
    </div>

    <div>
        <label for="notes" class="block text-xs font-medium text-stone-700 mb-1">Catatan (Opsional)</label>
        <input type="text" name="notes" id="notes" maxlength="255"
               value="{{ old('notes', $zakatFitrah->notes ?? '') }}"
               placeholder="Contoh: Untuk 4 orang sekeluarga (Bpk, Ibu, 2 Anak)"
               class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
    </div>
</div>

@push('scripts')
<script>
    const isEditMode = {{ isset($zakatFitrah) ? 'true' : 'false' }};

    function toggleZakatType() {
        const selected = document.querySelector('input[name="type"]:checked')?.value || 'beras';
        const berasBox = document.getElementById('field-beras');
        const uangBox = document.getElementById('field-uang');
        const riceInput = document.getElementById('rice_kg');
        const moneyInput = document.getElementById('money_amount');

        if (selected === 'beras') {
            berasBox.classList.remove('hidden');
            uangBox.classList.add('hidden');
            riceInput.required = true;
            moneyInput.required = false;
        } else {
            berasBox.classList.add('hidden');
            uangBox.classList.remove('hidden');
            riceInput.required = false;
            moneyInput.required = true;
        }
    }

    function recalculateZakat() {
        const people = parseInt(document.getElementById('people_count').value || '1', 10);
        const riceRate = parseFloat(document.getElementById('rice_per_person').value || '2.5');
        const moneyRate = parseInt(document.getElementById('money_per_person').value || '45000', 10);

        document.getElementById('rice_kg').value = (people * riceRate).toFixed(2).replace(/\.00$/, '');
        document.getElementById('money_amount').value = people * moneyRate;
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleZakatType();
        if (!isEditMode) {
            recalculateZakat();
        }
    });
</script>
@endpush
