@extends('layouts.admin')

@section('title', 'Kelola Admin')

@section('topbar-actions')
    <a href="{{ route('admin.admin-users.create') }}"
       class="inline-flex items-center gap-2 h-9 px-3 rounded-radius-md bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold">
        <x-icon name="plus" class="w-4 h-4"/> Tambah admin
    </a>
@endsection

@section('content')
    <div class="mb-6">
        <h2 class="text-[22px] font-semibold text-brand-950">Kelola administrator</h2>
        <p class="text-[13px] text-neutral-500">Hanya administrator yang sudah login yang dapat menambah atau menghapus admin lain.</p>
    </div>

    <div class="bg-white rounded-radius-lg border border-neutral-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-neutral-50 text-[12px] font-semibold text-neutral-700">
                        <th class="px-5 py-3 border-b border-neutral-200">Nama</th>
                        <th class="px-5 py-3 border-b border-neutral-200">Email</th>
                        <th class="px-5 py-3 border-b border-neutral-200 hidden md:table-cell">Bergabung</th>
                        <th class="px-5 py-3 border-b border-neutral-200 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($admins as $admin)
                        <tr class="border-b border-neutral-200 last:border-0 align-middle">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-brand-700 text-white flex items-center justify-center text-sm font-semibold shrink-0">
                                        {{ $admin->initials() }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-neutral-950">{{ $admin->name }}</p>
                                        @if ($admin->id === auth()->id())
                                            <span class="text-[11px] text-brand-700 font-medium">Akun Anda</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-neutral-700">{{ $admin->email }}</td>
                            <td class="px-5 py-3.5 text-[13px] text-neutral-500 hidden md:table-cell">
                                {{ $admin->created_at->timezone(config('app.timezone'))->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if ($admin->id !== auth()->id())
                                    <form method="POST"
                                          action="{{ route('admin.admin-users.destroy', $admin) }}"
                                          data-confirm="Hapus administrator?|{{ $admin->email }} tidak akan dapat masuk ke dashboard setelah dihapus.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 h-9 px-3 rounded-radius-md border border-danger-600/30 text-danger-600 hover:bg-danger-100 text-[13px] font-semibold">
                                            <x-icon name="trash" class="w-4 h-4"/> Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[13px] text-neutral-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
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
                        class="h-10 px-4 rounded-radius-md bg-danger-600 hover:bg-danger-600/90 text-white text-sm font-semibold">Hapus admin</button>
            </div>
        </div>
    </div>
@endpush
