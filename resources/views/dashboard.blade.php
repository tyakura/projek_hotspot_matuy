@extends('layouts.admin')

@section('title', 'Dashboard')

@section('topbar-actions')
    <a href="{{ route('admin.dashboard') }}"
       class="hidden sm:inline-flex items-center gap-2 h-9 px-3 rounded-radius-md border border-neutral-300 text-sm font-medium text-neutral-700 hover:bg-neutral-50">
        <x-icon name="refresh" class="w-4 h-4"/> Muat ulang
    </a>
@endsection

@section('content')
    {{-- Status koneksi MikroTik (ADM-08) --}}
    <div class="mb-6 rounded-radius-lg border px-4 py-3 flex items-start gap-3
                {{ $status['available'] ? 'border-success-600/30 bg-success-100' : 'border-danger-600/30 bg-danger-100' }}">
        <x-icon :name="$status['available'] ? 'check-circle' : 'alert-triangle'"
                :class="$status['available'] ? 'text-success-600' : 'text-danger-600'"
                class="w-5 h-5 shrink-0"/>
        <div class="min-w-0">
            <p class="text-sm font-semibold text-neutral-950">
                {{ $status['available'] ? 'Terhubung ke MikroTik' : 'Koneksi MikroTik tidak tersedia' }}
            </p>
            @if (! $status['available'])
                <p class="text-[13px] text-neutral-700 mt-0.5">{{ $status['message'] ?: 'Periksa konfigurasi API pada .env dan jaringan ke router.' }}</p>
            @else
                <p class="text-[13px] text-neutral-700 mt-0.5">
                    Data terakhir diperbarui: {{ $fetchedAt?->timezone(config('app.timezone'))->format('H:i:s') ?? '-' }}
                </p>
            @endif
        </div>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-radius-lg border border-neutral-200 p-5">
            <div class="flex items-center gap-2 text-neutral-500 mb-3">
                <x-icon name="user-round" class="w-4 h-4"/> <span class="text-[12px] font-medium">Total akun hotspot</span>
            </div>
            <p class="text-[32px] font-bold leading-10 text-brand-950 tabular-nums">{{ $stats['accounts'] }}</p>
            <p class="text-[12px] text-neutral-500 mt-1">Akun terdaftar di router</p>
        </div>
        <div class="bg-white rounded-radius-lg border border-neutral-200 p-5">
            <div class="flex items-center gap-2 text-neutral-500 mb-3">
                <x-icon name="wifi" class="w-4 h-4"/> <span class="text-[12px] font-medium">Pengguna aktif</span>
            </div>
            <p class="text-[32px] font-bold leading-10 text-brand-700 tabular-nums">{{ $stats['active'] }}</p>
            <p class="text-[12px] text-neutral-500 mt-1">Sesi hotspot berjalan</p>
        </div>
        <div class="bg-white rounded-radius-lg border border-neutral-200 p-5">
            <div class="flex items-center gap-2 text-neutral-500 mb-3">
                <x-icon name="arrow-down" class="w-4 h-4"/> <span class="text-[12px] font-medium">Total unduhan</span>
            </div>
            <p class="text-[32px] font-bold leading-10 text-brand-900 tabular-nums">{{ $stats['download'] }}</p>
            <p class="text-[12px] text-neutral-500 mt-1">Akumulasi sesi aktif saat ini</p>
        </div>
        <div class="bg-white rounded-radius-lg border border-neutral-200 p-5">
            <div class="flex items-center gap-2 text-neutral-500 mb-3">
                <x-icon name="arrow-up" class="w-4 h-4"/> <span class="text-[12px] font-medium">Total unggahan</span>
            </div>
            <p class="text-[32px] font-bold leading-10 text-brand-900 tabular-nums">{{ $stats['upload'] }}</p>
            <p class="text-[12px] text-neutral-500 mt-1">Akumulasi sesi aktif saat ini</p>
        </div>
    </div>

    {{-- Tabel ringkas pengguna aktif --}}
    <div class="bg-white rounded-radius-lg border border-neutral-200">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-neutral-200">
            <div>
                <h2 class="text-lg font-semibold text-brand-950">Pengguna aktif</h2>
                <p class="text-[12px] text-neutral-500">Data sesi langsung dari MikroTik</p>
            </div>
            <a href="{{ route('admin.sessions.index') }}"
               class="inline-flex items-center gap-2 h-9 px-3 rounded-radius-md bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold">
                Lihat semua <x-icon name="users" class="w-4 h-4"/>
            </a>
        </div>

        @if (! $status['available'])
            <div class="px-5 py-10 text-center">
                <x-icon name="wifi-off" class="w-6 h-6 mx-auto text-neutral-300 mb-2"/>
                <p class="text-sm font-semibold text-neutral-950">Data tidak tersedia</p>
                <p class="text-[13px] text-neutral-500 mt-1">Koneksi ke MikroTik gagal. Dashboard tidak menampilkan data dummy.</p>
            </div>
        @elseif (count($recentSessions) === 0)
            <div class="px-5 py-10 text-center">
                <x-icon name="wifi" class="w-6 h-6 mx-auto text-neutral-300 mb-2"/>
                <p class="text-sm font-semibold text-neutral-950">Belum ada pengguna aktif</p>
                <p class="text-[13px] text-neutral-500 mt-1">Pengguna yang berhasil terhubung akan muncul di sini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-neutral-50 text-[12px] font-semibold text-neutral-700">
                            <th class="px-5 py-3 border-b border-neutral-200">Username</th>
                            <th class="px-5 py-3 border-b border-neutral-200">IP</th>
                            <th class="px-5 py-3 border-b border-neutral-200 hidden md:table-cell">Uptime</th>
                            <th class="px-5 py-3 border-b border-neutral-200 hidden lg:table-cell">Unduh/Unggah</th>
                            <th class="px-5 py-3 border-b border-neutral-200">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentSessions as $s)
                            <tr class="border-b border-neutral-200 last:border-0">
                                <td class="px-5 py-3.5 text-sm font-medium text-neutral-950">{{ $s['user'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-neutral-700 tabular-nums">{{ $s['address'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-neutral-700 tabular-nums hidden md:table-cell">{{ $s['uptime'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-neutral-700 tabular-nums hidden lg:table-cell">
                                    {{ $s['bytes-in-nice'] ?? \App\Services\MikrotikService::formatBytes($s['bytes-in'] ?? 0) }} /
                                    {{ $s['bytes-out-nice'] ?? \App\Services\MikrotikService::formatBytes($s['bytes-out'] ?? 0) }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-radius-sm bg-success-100 text-[12px] font-medium text-success-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-success-600"></span> Aktif
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
