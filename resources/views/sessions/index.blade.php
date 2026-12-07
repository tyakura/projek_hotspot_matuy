@extends('layouts.admin')

@section('title', 'Pengguna Aktif')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-[22px] font-semibold text-brand-950">Pengguna aktif</h2>
            <p class="text-[13px] text-neutral-500">
                {{ $fetchedAt ? 'Data diperbarui '.$fetchedAt->timezone(config('app.timezone'))->format('H:i:s') : 'Data tidak tersedia' }}
            </p>
        </div>
        <a href="{{ route('admin.sessions.index') }}"
           class="inline-flex items-center gap-2 h-10 px-4 rounded-radius-md bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold">
            <x-icon name="refresh" class="w-4 h-4"/> Muat ulang
        </a>
    </div>

    <div class="mb-6 rounded-radius-lg border px-4 py-3 flex items-start gap-3
                {{ $status['available'] ? 'border-success-600/30 bg-success-100' : 'border-danger-600/30 bg-danger-100' }}">
        <x-icon :name="$status['available'] ? 'check-circle' : 'alert-triangle'"
                :class="$status['available'] ? 'text-success-600' : 'text-danger-600'"
                class="w-5 h-5 shrink-0"/>
        <p class="text-sm text-neutral-950">
            @if ($status['available'])
                Daftar sesi diambil langsung dari <code class="text-[13px]">/ip/hotspot/active</code> MikroTik.
            @else
                {{ $status['message'] ?: 'Koneksi ke MikroTik gagal. Daftar sesi tidak dapat diambil.' }}
            @endif
        </p>
    </div>

    <div class="bg-white rounded-radius-lg border border-neutral-200">
        @if (! $status['available'])
            <div class="px-5 py-12 text-center">
                <x-icon name="wifi-off" class="w-6 h-6 mx-auto text-neutral-300 mb-2"/>
                <p class="text-sm font-semibold text-neutral-950">Data tidak tersedia</p>
                <p class="text-[13px] text-neutral-500 mt-1">Periksa koneksi API MikroTik. Tidak ada data dummy yang ditampilkan.</p>
            </div>
        @elseif (count($sessions) === 0)
            <div class="px-5 py-12 text-center">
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
                            <th class="px-5 py-3 border-b border-neutral-200 hidden md:table-cell">MAC</th>
                            <th class="px-5 py-3 border-b border-neutral-200 hidden md:table-cell">Uptime</th>
                            <th class="px-5 py-3 border-b border-neutral-200 hidden lg:table-cell">Sisa waktu</th>
                            <th class="px-5 py-3 border-b border-neutral-200 hidden lg:table-cell">Unduh/Unggah</th>
                            <th class="px-5 py-3 border-b border-neutral-200">Status</th>
                            <th class="px-5 py-3 border-b border-neutral-200 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sessions as $s)
                            <tr class="border-b border-neutral-200 last:border-0 align-middle">
                                <td class="px-5 py-3.5 text-sm font-medium text-neutral-950">{{ $s['user'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-neutral-700 tabular-nums">{{ $s['address'] }}</td>
                                <td class="px-5 py-3.5 text-[13px] text-neutral-500 tabular-nums hidden md:table-cell">{{ $s['mac-address'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-neutral-700 tabular-nums hidden md:table-cell">{{ $s['uptime'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-neutral-700 tabular-nums hidden lg:table-cell">{{ $s['session-time-left'] ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-sm text-neutral-700 tabular-nums hidden lg:table-cell">
                                    {{ $s['bytes-in-nice'] ?? \App\Services\MikrotikService::formatBytes($s['bytes-in'] ?? 0) }} /
                                    {{ $s['bytes-out-nice'] ?? \App\Services\MikrotikService::formatBytes($s['bytes-out'] ?? 0) }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-radius-sm bg-success-100 text-[12px] font-medium text-success-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-success-600"></span> Aktif
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <form method="POST"
                                          action="{{ route('admin.sessions.disconnect', rawurlencode((string) $s['id'])) }}"
                                          data-confirm="Putuskan koneksi pengguna?|Pengguna {{ $s['user'] }} akan dikeluarkan dari sesi hotspot aktif.">
                                        @csrf
                                        <input type="hidden" name="username" value="{{ $s['user'] }}">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 h-9 px-3 rounded-radius-md bg-danger-600 hover:bg-danger-600/90 text-white text-[13px] font-semibold">
                                            <x-icon name="wifi-off" class="w-4 h-4"/> Putuskan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <div data-confirm-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-brand-950/60 p-4">
        <div class="w-full max-w-md bg-white rounded-radius-xl shadow-lg p-6">
            <div class="flex items-start gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-danger-100 flex items-center justify-center shrink-0">
                    <x-icon name="wifi-off" class="w-5 h-5 text-danger-600"/>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-brand-950" data-confirm-title></h3>
                    <p class="text-sm text-neutral-700 mt-1" data-confirm-body></p>
                </div>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" data-confirm-cancel
                        class="h-10 px-4 rounded-radius-md border border-neutral-300 text-sm font-medium text-neutral-700 hover:bg-neutral-50">Batal</button>
                <button type="button" data-confirm-ok
                        class="h-10 px-4 rounded-radius-md bg-danger-600 hover:bg-danger-600/90 text-white text-sm font-semibold">Putuskan koneksi</button>
            </div>
        </div>
    </div>
@endpush
