@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    @include('admin.partials.header-card', [
        'title' => 'Kategori Transaksi',
        'subtitle' => 'Atur pos pemasukan dan pengeluaran kas masjid.',
    ])

    {{-- Satu Card Terpadu: Tambah Kategori + Daftar Kategori --}}
    <div class="bg-white/95 border border-emerald-900/15 border-t-2 border-t-emerald-800/60 rounded-xl shadow-sm overflow-hidden">
        {{-- Bagian Form Tambah Kategori --}}
        <div class="relative px-5 py-4 border-b border-stone-200 overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-900 text-sm">Tambah Kategori Baru</h2>
        </div>

        <div class="p-5 border-b border-stone-200 bg-[#FAF8F2]/60">
            @if ($errors->any())
                <div class="mb-4 p-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('categories.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                @csrf
                <div class="sm:col-span-6">
                    <label for="name" class="block text-xs font-medium text-stone-700 mb-1">Nama Kategori</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Infaq Subuh"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                </div>

                <div class="sm:col-span-3">
                    <label for="type" class="block text-xs font-medium text-stone-700 mb-1">Jenis</label>
                    <select name="type" id="type" required
                            class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                        <option value="income" {{ old('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <button type="submit"
                            class="w-full py-2 px-4 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-medium rounded-md transition cursor-pointer">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>

        {{-- Bagian Daftar Kategori --}}
        <div class="relative px-5 py-3.5 border-b border-stone-200 bg-[#FAF8F2] overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-800 text-xs uppercase tracking-wider">
                Daftar Kategori ({{ $categories->count() }})
            </h2>
        </div>

        @if ($categories->isEmpty())
            <div class="p-8 text-center text-sm text-stone-500">Belum ada kategori.</div>
        @else
            {{-- Tampilan HP --}}
            <div class="divide-y divide-stone-100 md:hidden">
                @foreach ($categories as $category)
                    <div class="p-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-medium text-sm text-stone-900">{{ $category->name }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="px-2 py-0.5 text-xs rounded {{ $category->type === 'income' ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-800' }}">
                                    {{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                </span>
                                <span class="text-xs text-stone-400">{{ $category->transactions_count }} transaksi</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button"
                                    onclick="openEditCategory({{ $category->id }}, @js($category->name), @js($category->type))"
                                    class="px-2.5 py-1 text-xs font-medium text-stone-700 bg-stone-100 hover:bg-stone-200 rounded cursor-pointer">
                                Edit
                            </button>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-2.5 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tampilan Desktop (Tabel Sejajar dengan Kolom Jenis) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#FAF8F2] text-stone-600 text-xs uppercase border-b border-emerald-900/15">
                        <tr>
                            <th class="px-5 py-3 font-medium">Nama Kategori</th>
                            <th class="px-5 py-3 font-medium">Jenis</th>
                            <th class="px-5 py-3 font-medium">Jumlah Transaksi</th>
                            <th class="px-5 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($categories as $category)
                            <tr class="hover:bg-stone-50/70">
                                <td class="px-5 py-3 font-medium text-stone-900">{{ $category->name }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 text-xs rounded {{ $category->type === 'income' ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-800' }}">
                                        {{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-stone-500 text-xs">{{ $category->transactions_count }} transaksi</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                                onclick="openEditCategory({{ $category->id }}, @js($category->name), @js($category->type))"
                                                class="px-3 py-1 text-xs font-medium text-stone-700 bg-stone-100 hover:bg-stone-200 rounded cursor-pointer">
                                            Edit
                                        </button>

                                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                              onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded cursor-pointer">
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
        @endif
    </div>

    {{-- Modal Edit Kategori --}}
    <div id="edit-category-modal" class="fixed inset-0 bg-stone-900/40 z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-xl border border-stone-200 w-full max-w-md p-5 shadow-lg">
            <h3 class="font-semibold text-stone-900 text-base mb-4">Edit Kategori</h3>
            <form id="edit-category-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_name" class="block text-xs font-medium text-stone-700 mb-1">Nama Kategori</label>
                    <input type="text" name="name" id="edit_name" required
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="edit_type" class="block text-xs font-medium text-stone-700 mb-1">Jenis</label>
                    <select name="type" id="edit_type" required
                            class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-white">
                        <option value="income">Pemasukan</option>
                        <option value="expense">Pengeluaran</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditCategory()"
                            class="px-4 py-2 text-sm text-stone-600 hover:bg-stone-100 rounded-md cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-emerald-800 hover:bg-emerald-900 rounded-md cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openEditCategory(id, name, type) {
        const modal = document.getElementById('edit-category-modal');
        const form = document.getElementById('edit-category-form');
        form.action = `/dashboard/categories/${id}`;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_type').value = type;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditCategory() {
        const modal = document.getElementById('edit-category-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
