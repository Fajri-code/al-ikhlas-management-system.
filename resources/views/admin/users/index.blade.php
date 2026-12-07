@extends('layouts.admin')

@section('title', 'Kelola Pengurus')

@section('content')
    @include('admin.partials.header-card', [
        'title' => 'Kelola Akun Pengurus',
        'subtitle' => 'Tambahkan akun untuk bendahara atau pengurus DKM lain yang berhak mencatat kas.',
    ])

    {{-- Satu Card Terpadu: Tambah Pengurus + Daftar Pengurus --}}
    <div class="bg-white/95 border border-emerald-900/15 border-t-2 border-t-emerald-800/60 rounded-xl shadow-sm overflow-hidden">
        {{-- Bagian Form Tambah Pengurus --}}
        <div class="relative px-5 py-4 border-b border-stone-200 overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-900 text-sm">Tambah Pengurus Baru</h2>
        </div>

        <div class="p-5 border-b border-stone-200 bg-[#FAF8F2]/60">
            @if ($errors->any())
                <div class="mb-4 p-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('users.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-medium text-stone-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Ahmad (Bendahara)"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="email" class="block text-xs font-medium text-stone-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                           placeholder="bendahara@alikhlas.com"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-stone-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required minlength="8"
                           placeholder="Minimal 8 karakter"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-medium text-stone-700 mb-1">Ulangi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                           placeholder="Ulangi password"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div class="sm:col-span-2 lg:col-span-4 flex justify-end pt-1">
                    <button type="submit"
                            class="w-full sm:w-auto px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-medium rounded-lg transition cursor-pointer">
                        Tambah Pengurus
                    </button>
                </div>
            </form>
        </div>

        {{-- Bagian Daftar Pengurus --}}
        <div class="relative px-5 py-3.5 border-b border-stone-200 bg-[#FAF8F2] overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-800 text-xs uppercase tracking-wider">
                Daftar Pengurus ({{ $users->count() }})
            </h2>
        </div>

        {{-- Tampilan HP --}}
        <div class="divide-y divide-stone-100 md:hidden">
            @foreach ($users as $user)
                <div class="p-4 flex items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-sm text-stone-900">{{ $user->name }}</span>
                            @if ($user->id === auth()->id())
                                <span class="px-2 py-0.5 text-xs rounded bg-emerald-50 text-emerald-800">Anda</span>
                            @endif
                        </div>
                        <p class="text-xs text-stone-500 mt-0.5">{{ $user->email }}</p>
                    </div>
                    @if ($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                              onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-2.5 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Tampilan Desktop --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#FAF8F2] text-stone-600 text-xs uppercase border-b border-emerald-900/15">
                    <tr>
                        <th class="px-5 py-3 font-medium">Nama Pengurus</th>
                        <th class="px-5 py-3 font-medium">Email</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($users as $user)
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-5 py-3 font-medium text-stone-900">{{ $user->name }}</td>
                            <td class="px-5 py-3 text-stone-600">{{ $user->email }}</td>
                            <td class="px-5 py-3 whitespace-nowrap">
                                @if ($user->id === auth()->id())
                                    <span class="px-2 py-0.5 text-xs rounded bg-emerald-50 text-emerald-800">Sedang Login</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs rounded bg-stone-100 text-stone-600">Aktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-stone-300">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
