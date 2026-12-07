@extends('layouts.admin')

@section('title', 'Ubah Akun Hotspot')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <h2 class="text-[22px] font-semibold text-brand-950">Ubah akun: {{ $account['name'] }}</h2>
            <p class="text-[13px] text-neutral-500">
                Pemakaian saat ini: {{ $account['uptime'] ?? '0s' }} · Profile: {{ $account['profile'] ?? 'default' }}
            </p>
        </div>

        <div class="bg-white rounded-radius-lg border border-neutral-200 p-6 sm:p-8">
            @if ($errors->any())
                <div class="mb-4 flex items-start gap-3 rounded-radius-lg border border-danger-600/30 bg-danger-100 px-4 py-3">
                    <x-icon name="alert-circle" class="w-5 h-5 text-danger-600 shrink-0"/>
                    <p class="text-sm text-neutral-950">{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.accounts.update', rawurlencode($account['name'])) }}" class="space-y-4">
                @csrf
                @method('PUT')
                @php
                    $isEdit = true;
                    $username = $account['name'];
                    $profile = $account['profile'] ?? '';
                    $limitUptime = $account['limit-uptime'] ?? '';
                    $comment = $account['comment'] ?? '';
                @endphp
                @include('accounts.form')
                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="h-10 px-5 rounded-radius-md bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold">Simpan perubahan</button>
                    <a href="{{ route('admin.accounts.index') }}"
                       class="h-10 px-5 rounded-radius-md border border-neutral-300 text-sm font-medium text-neutral-700 hover:bg-neutral-50 inline-flex items-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
