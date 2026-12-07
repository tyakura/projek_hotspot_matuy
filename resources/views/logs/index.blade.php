@extends('layouts.admin')

@section('title', 'Log Aktivitas')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h2 class="text-[22px] font-semibold text-brand-950">Log aktivitas</h2>
            <p class="text-[13px] text-neutral-500">Riwayat tindakan administrator. Password tidak pernah dicatat.</p>
        </div>
        <form method="GET" class="flex gap-2">
            <div class="relative">
                <x-icon name="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400"/>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari aksi atau username…"
                       class="h-10 pl-9 pr-3 w-56 rounded-radius-md border border-neutral-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
            </div>
            <button type="submit"
                    class="h-10 px-4 rounded-radius-md border border-neutral-300 text-sm font-medium text-neutral-700 hover:bg-neutral-50">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-radius-lg border border-neutral-200">
        @if (count($logs) === 0)
            <div class="px-5 py-12 text-center">
                <x-icon name="history" class="w-6 h-6 mx-auto text-neutral-300 mb-2"/>
                <p class="text-sm font-semibold text-neutral-950">Belum ada aktivitas tercatat</p>
                <p class="text-[13px] text-neutral-500 mt-1">Tindakan admin akan tercatat di sini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-neutral-50 text-[12px] font-semibold text-neutral-700">
                            <th class="px-5 py-3 border-b border-neutral-200">Waktu</th>
                            <th class="px-5 py-3 border-b border-neutral-200">Admin</th>
                            <th class="px-5 py-3 border-b border-neutral-200">Aksi</th>
                            <th class="px-5 py-3 border-b border-neutral-200 hidden md:table-cell">Target</th>
                            <th class="px-5 py-3 border-b border-neutral-200 hidden lg:table-cell">Keterangan</th>
                            <th class="px-5 py-3 border-b border-neutral-200">Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr class="border-b border-neutral-200 last:border-0 align-middle">
                                <td class="px-5 py-3.5 text-[13px] text-neutral-700 tabular-nums whitespace-nowrap">
                                    {{ $log->created_at?->timezone(config('app.timezone'))->format('d M H:i') }}
                                </td>
                                <td class="px-5 py-3.5 text-sm text-neutral-950">{{ $log->admin?->name ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-sm font-medium text-brand-900">{{ $log->action }}</td>
                                <td class="px-5 py-3.5 text-sm text-neutral-700 hidden md:table-cell">{{ $log->target_username ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-[13px] text-neutral-500 hidden lg:table-cell">{{ $log->description ?? '—' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-radius-sm text-[12px] font-medium
                                                 {{ $log->result === 'success' ? 'bg-success-100 text-success-600' : 'bg-danger-100 text-danger-600' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $log->result === 'success' ? 'bg-success-600' : 'bg-danger-600' }}"></span>
                                        {{ $log->result === 'success' ? 'Berhasil' : 'Gagal' }}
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
