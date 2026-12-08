<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Smart Hotspot Management</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-neutral-100">
    <div class="flex min-h-screen">
        {{-- Sidebar (desktop) --}}
        <aside class="hidden lg:flex lg:flex-col w-[248px] shrink-0 bg-brand-950 text-white">
            <div class="flex items-center gap-3 px-6 h-16 border-b border-brand-800/60">
                <div class="w-9 h-9 rounded-radius-md bg-brand-700 flex items-center justify-center">
                    <x-icon name="wifi" class="w-5 h-5 text-white"/>
                </div>
                <div>
                    <p class="text-sm font-semibold leading-tight">Smart Hotspot</p>
                    <p class="text-[12px] text-brand-200/80">Management System</p>
                </div>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'bg-brand-800 text-white' : 'text-brand-200/80 hover:bg-brand-900 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-radius-md text-sm font-medium">
                    <x-icon name="layout-dashboard" class="w-5 h-5"/> Dashboard
                </a>
                <a href="{{ route('admin.sessions.index') }}"
                   class="{{ request()->routeIs('admin.sessions.*') ? 'bg-brand-800 text-white' : 'text-brand-200/80 hover:bg-brand-900 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-radius-md text-sm font-medium">
                    <x-icon name="wifi" class="w-5 h-5"/> Pengguna aktif
                </a>
                <a href="{{ route('admin.accounts.index') }}"
                   class="{{ request()->routeIs('admin.accounts.*') ? 'bg-brand-800 text-white' : 'text-brand-200/80 hover:bg-brand-900 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-radius-md text-sm font-medium">
                    <x-icon name="user-round" class="w-5 h-5"/> Akun hotspot
                </a>
                <a href="{{ route('admin.logs.index') }}"
                   class="{{ request()->routeIs('admin.logs.*') ? 'bg-brand-800 text-white' : 'text-brand-200/80 hover:bg-brand-900 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-radius-md text-sm font-medium">
                    <x-icon name="history" class="w-5 h-5"/> Log aktivitas
                </a>
                <a href="{{ route('admin.admin-users.index') }}"
                   class="{{ request()->routeIs('admin.admin-users.*') ? 'bg-brand-800 text-white' : 'text-brand-200/80 hover:bg-brand-900 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-radius-md text-sm font-medium">
                    <x-icon name="settings" class="w-5 h-5"/> Kelola admin
                </a>
            </nav>

            <div class="px-3 pb-4">
                <div class="rounded-radius-lg bg-brand-900/60 p-4">
                    <p class="text-[12px] text-brand-200/80">Portal pengguna</p>
                    <a href="{{ route('portal.preview') }}" target="_blank"
                       class="mt-1 inline-flex items-center gap-2 text-sm font-medium text-brand-400 hover:text-brand-200">
                        Lihat captive portal <x-icon name="wifi" class="w-4 h-4"/>
                    </a>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            <header class="h-16 bg-white border-b border-neutral-200 flex items-center justify-between px-4 sm:px-6 lg:px-8 gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" data-sidebar-toggle
                            class="lg:hidden p-2 rounded-radius-md hover:bg-neutral-100" aria-label="Buka menu">
                        <x-icon name="settings" class="w-5 h-5"/>
                    </button>
                    <h1 class="text-lg sm:text-xl font-bold text-brand-950 truncate">@yield('title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3">
                    @yield('topbar-actions')
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-semibold text-neutral-950">{{ auth()->user()->name }}</p>
                        <p class="text-[12px] text-neutral-500">Administrator</p>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-brand-700 text-white flex items-center justify-center text-sm font-semibold">
                        {{ auth()->user()->initials() }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="p-2 rounded-radius-md text-neutral-500 hover:bg-danger-100 hover:text-danger-600"
                                aria-label="Keluar">
                            <x-icon name="log-out" class="w-5 h-5"/>
                        </button>
                    </form>
                </div>
            </header>

            {{-- Notifikasi flash --}}
            @if (session('success'))
                <div data-toast class="mx-4 sm:mx-6 lg:mx-8 mt-4 flex items-start gap-3 rounded-radius-lg border border-success-600/30 bg-success-100 px-4 py-3">
                    <x-icon name="check-circle" class="w-5 h-5 text-success-600 shrink-0"/>
                    <p class="text-sm text-neutral-950">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div data-toast class="mx-4 sm:mx-6 lg:mx-8 mt-4 flex items-start gap-3 rounded-radius-lg border border-danger-600/30 bg-danger-100 px-4 py-3">
                    <x-icon name="alert-circle" class="w-5 h-5 text-danger-600 shrink-0"/>
                    <p class="text-sm text-neutral-950">{{ session('error') }}</p>
                </div>
            @endif

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>

            <footer class="px-4 sm:px-6 lg:px-8 py-4 text-[12px] text-neutral-500">
                Smart Hotspot Management System — data ditampilkan langsung dari MikroTik.
            </footer>
        </div>
    </div>

    {{-- Drawer menu mobile --}}
    <div data-sidebar-overlay class="hidden fixed inset-0 z-40 bg-brand-950/60"></div>
    <div data-sidebar-drawer class="fixed inset-y-0 left-0 z-50 w-[248px] bg-brand-950 text-white -translate-x-full transition-transform lg:hidden">
        <div class="flex items-center gap-3 px-6 h-16 border-b border-brand-800/60">
            <x-icon name="wifi" class="w-5 h-5 text-brand-400"/>
            <p class="text-sm font-semibold">Smart Hotspot</p>
        </div>
        <nav class="px-3 py-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-radius-md text-sm text-brand-200/80 hover:bg-brand-900">Dashboard</a>
            <a href="{{ route('admin.sessions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-radius-md text-sm text-brand-200/80 hover:bg-brand-900">Pengguna aktif</a>
            <a href="{{ route('admin.accounts.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-radius-md text-sm text-brand-200/80 hover:bg-brand-900">Akun hotspot</a>
            <a href="{{ route('admin.logs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-radius-md text-sm text-brand-200/80 hover:bg-brand-900">Log aktivitas</a>
        </nav>
    </div>

    @stack('scripts')
</body>
</html>
