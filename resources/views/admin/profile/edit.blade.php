@extends('layouts.admin')

@section('title', 'Profil & Password')

@section('content')
    @include('admin.partials.header-card', [
        'title' => 'Profil & Keamanan',
        'subtitle' => 'Perbarui nama, email, atau ganti password akun Anda.',
    ])

    @if ($errors->any())
        <div class="mb-5 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Satu Card Terpadu: Informasi Akun + Ganti Password --}}
    <div class="relative bg-white/95 border border-emerald-900/15 border-t-2 border-t-emerald-800/60 rounded-xl shadow-sm overflow-hidden">
        @include('admin.partials.card-floral')

        {{-- Bagian 1: Informasi Akun --}}
        <div class="relative px-5 py-4 border-b border-stone-200 overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-900 text-sm">Informasi Akun</h2>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="relative z-10 p-5 sm:p-6 border-b border-stone-200">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-medium text-stone-700 mb-1">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="email" class="block text-xs font-medium text-stone-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit"
                        class="px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-medium rounded-lg transition cursor-pointer">
                    Simpan Profil
                </button>
            </div>
        </form>

        {{-- Bagian 2: Ganti Password --}}
        <div class="relative px-5 py-4 border-b border-stone-200 bg-[#FAF8F2] overflow-hidden">
            @include('admin.partials.table-bar-motif')
            <h2 class="relative z-10 font-semibold text-stone-900 text-sm">Ganti Password</h2>
        </div>

        <form action="{{ route('profile.password') }}" method="POST" class="relative z-10 p-5 sm:p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="current_password" class="block text-xs font-medium text-stone-700 mb-1">Password Saat Ini</label>
                    <input type="password" name="current_password" id="current_password" required
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-stone-700 mb-1">Password Baru</label>
                    <input type="password" name="password" id="password" required minlength="8"
                           placeholder="Minimal 8 karakter"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-medium text-stone-700 mb-1">Ulangi Password Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                           class="w-full px-3 py-2 text-sm bg-white border border-stone-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit"
                        class="px-5 py-2 bg-stone-800 hover:bg-stone-900 text-white text-sm font-medium rounded-lg transition cursor-pointer">
                    Ubah Password
                </button>
            </div>
        </form>
    </div>
@endsection
