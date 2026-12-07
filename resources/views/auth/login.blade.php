<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — Smart Hotspot Management</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-brand-950 flex items-center justify-center p-4">
    <div class="w-full max-w-[420px]">
        <div class="flex items-center gap-3 justify-center mb-6">
            <div class="w-10 h-10 rounded-radius-md bg-brand-700 flex items-center justify-center">
                <x-icon name="wifi" class="w-6 h-6 text-white"/>
            </div>
            <div>
                <p class="text-white font-bold leading-tight">Smart Hotspot</p>
                <p class="text-brand-200/70 text-[12px]">Management System</p>
            </div>
        </div>

        <div class="bg-white rounded-radius-xl p-6 sm:p-8 shadow-lg">
            <h1 class="text-[28px] font-bold text-brand-950 leading-9">Masuk ke Dashboard</h1>
            <p class="text-sm text-neutral-500 mt-1 mb-6">Halaman ini khusus administrator aplikasi.</p>

            @if ($errors->any())
                <div class="mb-4 flex items-start gap-3 rounded-radius-lg border border-danger-600/30 bg-danger-100 px-4 py-3">
                    <x-icon name="alert-circle" class="w-5 h-5 text-danger-600 shrink-0"/>
                    <p class="text-sm text-neutral-950">{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-[12px] font-medium text-neutral-700 mb-1.5">Email</label>
                    <input id="email" name="email" type="text" value="{{ old('email') }}" required
                           autocomplete="username" placeholder="admin@hotspot.local"
                           class="w-full h-11 px-3 rounded-radius-md border {{ $errors->has('email') ? 'border-danger-600' : 'border-neutral-300' }} bg-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
                </div>

                <div>
                    <label for="password" class="block text-[12px] font-medium text-neutral-700 mb-1.5">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required
                               autocomplete="current-password" placeholder="••••••••"
                               class="w-full h-11 px-3 pr-11 rounded-radius-md border {{ $errors->has('password') ? 'border-danger-600' : 'border-neutral-300' }} bg-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
                        <button type="button" data-password-toggle="#password"
                                class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 text-neutral-500 hover:text-brand-700"
                                aria-label="Tampilkan password">
                            <x-icon name="eye" class="w-4 h-4"/>
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm text-neutral-700">
                    <input type="checkbox" name="remember" value="1"
                           class="w-4 h-4 rounded border-neutral-300 text-brand-700 focus:ring-brand-700">
                    Ingat saya
                </label>

                <button type="submit"
                        class="w-full h-12 rounded-radius-md bg-brand-700 hover:bg-brand-800 disabled:opacity-60 text-white text-sm font-semibold transition-colors">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-[12px] text-brand-200/60 mt-6">
            Login pengguna hotspot dilakukan melalui captive portal Wi-Fi, bukan di halaman ini.
        </p>
    </div>

    @stack('scripts')
</body>
</html>
