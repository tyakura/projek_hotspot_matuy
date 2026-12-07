@extends('layouts.admin')

@section('title', 'Akun Hotspot')

@section('topbar-actions')
    <a href="{{ route('admin.accounts.create') }}"
       class="inline-flex items-center gap-2 h-9 px-3 rounded-radius-md bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold">
        <x-icon name="plus" class="w-4 h-4"/> Tambah akun
    </a>
@endsection

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h2 class="text-[22px] font-semibold text-brand-950">Akun hotspot</h2>
            <p class="text-[13px] text-neutral-500">
                {{ $fetchedAt ? 'Data diperbarui '.$fetchedAt->timezone(config('app.timezone'))->format('H:i:s') : 'Data tidak tersedia' }}
            </p>
        </div>
        <form method="GET" class="flex gap-2">
            <div class="relative">
                <x-icon name="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400"/>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari username…"
                       class="h-10 pl-9 pr-3 w-56 rounded-radius-md border border-neutral-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
            </div>
            <button type="submit"
                    class="h-10 px-4 rounded-radius-md border border-neutral-300 text-sm font-medium text-neutral-700 hover:bg-neutral-50">Cari</button>
        </form>
    </div>

    <div class="mb-6 rounded-radius-lg border px-4 py-3 flex items-start gap-3
                {{ $status['available'] ? 'border-success-600/30 bg-success-100' : 'border-danger-600/30 bg-danger-100' }}">
        <x-icon :name="$status['available'] ? 'check-circle' : 'alert-triangle'"
                :class="$status['available'] ? 'text-success-600' : 'text-danger-600'"
                class="w-5 h-5 shrink-0"/>
        <p class="text-sm text-neutral-950">
            @if ($status['available'])
                Akun dikelola langsung pada MikroTik melalui <code class="text-[13px]">/ip/hotspot/user</code>.
            @else
                {{ $status['message'] ?: 'Koneksi ke MikroTik gagal. Daftar akun tidak dapat diambil.' }}
            @endif
        </p>
    </div>

    <div class="bg-white rounded-radius-lg border border-neutral-200">
        @if (! $status['available'])
            <div class="px-5 py-12 text-center">
                <x-icon name="wifi-off" class="w-6 h-6 mx-auto text-neutral-300 mb-2"/>
                <p class="text-sm font-semibold text-neutral-950">Data tidak tersedia</p>
                <p class="text-[13px] text-neutral-500 mt-1">Koneksi API MikroTik gagal. Tidak ada data dummy.</p>
            </div>
        @elseif (count($accounts) === 0)
            <div class="px-5 py-12 text-center">
                <x-icon name="user-round" class="w-6 h-6 mx-auto text-neutral-300 mb-2"/>
                <p class="text-sm font-semibold text-neutral-950">{{ $search ? 'Akun tidak ditemukan' : 'Belum ada akun hotspot' }}</p>
                <p class="text-[13px] text-neutral-500 mt-1">{{ $search ? 'Coba kata kunci lain.' : 'Buat akun pertama dengan tombol tambah akun.' }}</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-neutral-50 text-[12px] font-semibold text-neutral-700">
                            <th class="px-5 py-3 border-b border-neutral-200">Username</th>
                            <th class="px-5 py-3 border-b border-neutral-200 hidden md:table-cell">Profile</th>
                            <th class="px-5 py-3 border-b border-neutral-200 hidden md:table-cell">Pemakaian</th>
                            <th class="px-5 py-3 border-b border-neutral-200">Batas durasi</th>
                            <th class="px-5 py-3 border-b border-neutral-200 hidden lg:table-cell">Keterangan</th>
                            <th class="px-5 py-3 border-b border-neutral-200 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($accounts as $a)
                            <tr class="border-b border-neutral-200 last:border-0 align-middle">
                                <td class="px-5 py-3.5">
                                    <p class="text-sm font-medium text-neutral-950">{{ $a['name'] }}</p>
                                    @if ($a['disabled'])
                                        <span class="mt-1 inline-block px-2 py-0.5 rounded-radius-sm bg-neutral-200 text-[11px] font-medium text-neutral-700">Dinonaktifkan</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-sm text-neutral-700 hidden md:table-cell">{{ $a['profile'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-neutral-700 tabular-nums hidden md:table-cell">{{ $a['uptime'] }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($a['limit-uptime'])
                                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-radius-sm bg-warning-100 text-[12px] font-medium text-warning-600">
                                            <x-icon name="clock" class="w-3.5 h-3.5"/> {{ $a['limit-uptime'] }}
                                        </span>
                                    @else
                                        <span class="text-sm text-neutral-500">Tanpa batas</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-[13px] text-neutral-500 hidden lg:table-cell">{{ $a['comment'] ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex gap-1.5">
                                        <a href="{{ route('admin.accounts.edit', rawurlencode($a['name'])) }}"
                                           class="inline-flex items-center justify-center w-9 h-9 rounded-radius-md border border-neutral-300 text-neutral-700 hover:bg-neutral-50"
                                           title="Ubah {{ $a['name'] }}">
                                            <x-icon name="pencil" class="w-4 h-4"/>
                                        </a>
                                        <form method="POST"
                                              action="{{ route('admin.accounts.destroy', rawurlencode($a['name'])) }}"
                                              data-confirm="Hapus akun hotspot?|Akun {{ $a['name'] }} akan dihapus permanen dari MikroTik.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center w-9 h-9 rounded-radius-md border border-danger-600/30 text-danger-600 hover:bg-danger-100"
                                                    title="Hapus {{ $a['name'] }}">
                                                <x-icon name="trash" class="w-4 h-4"/>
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
@endsection

@push('scripts')
    <div data-confirm-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-brand-950/60 p-4">
        <div class="w-full max-w-md bg-white rounded-radius-xl shadow-lg p-6">
            <div class="flex items-start gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-danger-100 flex items-center justify-center shrink-0">
                    <x-icon name="trash" class="w-5 h-5 text-danger-600"/>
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
                        class="h-10 px-4 rounded-radius-md bg-danger-600 hover:bg-danger-600/90 text-white text-sm font-semibold">Hapus</button>
            </div>
        </div>
    </div>
@endpush
