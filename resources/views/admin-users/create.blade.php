@extends('layouts.admin')

@section('title', 'Tambah Administrator')

@section('content')
    <div class="max-w-lg">
        <div class="mb-6">
            <h2 class="text-[22px] font-semibold text-brand-950">Tambah administrator baru</h2>
            <p class="text-[13px] text-neutral-500">Admin baru dapat masuk ke dashboard dan mengelola hotspot.</p>
        </div>

        <div class="bg-white rounded-radius-lg border border-neutral-200 p-6 sm:p-8">
            @if ($errors->any())
                <div class="mb-4 flex items-start gap-3 rounded-radius-lg border border-danger-600/30 bg-danger-100 px-4 py-3">
                    <x-icon name="alert-circle" class="w-5 h-5 text-danger-600 shrink-0"/>
                    <p class="text-sm text-neutral-950">{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.admin-users.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-[12px] font-medium text-neutral-700 mb-1.5">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                           placeholder="misal: Budi Santoso"
                           class="w-full h-11 px-3 rounded-radius-md border {{ $errors->has('name') ? 'border-danger-600' : 'border-neutral-300' }} bg-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
                    @error('name')<p class="mt-1 text-[12px] text-danger-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="block text-[12px] font-medium text-neutral-700 mb-1.5">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                           placeholder="admin@contoh.com"
                           class="w-full h-11 px-3 rounded-radius-md border {{ $errors->has('email') ? 'border-danger-600' : 'border-neutral-300' }} bg-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
                    @error('email')<p class="mt-1 text-[12px] text-danger-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="block text-[12px] font-medium text-neutral-700 mb-1.5">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required minlength="8"
                               autocomplete="new-password" placeholder="minimal 8 karakter"
                               class="w-full h-11 px-3 pr-11 rounded-radius-md border {{ $errors->has('password') ? 'border-danger-600' : 'border-neutral-300' }} bg-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
                        <button type="button" data-password-toggle="#password"
                                class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 text-neutral-500 hover:text-brand-700" aria-label="Tampilkan password">
                            <x-icon name="eye" class="w-4 h-4"/>
                        </button>
                    </div>
                    @error('password')<p class="mt-1 text-[12px] text-danger-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[12px] font-medium text-neutral-700 mb-1.5">Konfirmasi password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           autocomplete="new-password" placeholder="ulangi password"
                           class="w-full h-11 px-3 rounded-radius-md border {{ $errors->has('password_confirmation') ? 'border-danger-600' : 'border-neutral-300' }} bg-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="h-10 px-5 rounded-radius-md bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold">Tambah administrator</button>
                    <a href="{{ route('admin.admin-users.index') }}"
                       class="h-10 px-5 rounded-radius-md border border-neutral-300 text-sm font-medium text-neutral-700 hover:bg-neutral-50 inline-flex items-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
