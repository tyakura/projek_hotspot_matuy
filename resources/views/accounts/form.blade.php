{{-- Field form akun hotspot (dipakai create & edit) --}}
@php
    $isEdit = $isEdit ?? false;
    $username = $username ?? old('username');
    $profile = $profile ?? old('profile');
    $limitUptime = $limitUptime ?? old('limit_uptime');
    $comment = $comment ?? old('comment');
@endphp
<div>
    <label for="username" class="block text-[12px] font-medium text-neutral-700 mb-1.5">Username</label>
    <input id="username" name="username" type="text" value="{{ $username ?? '' }}" {{ $isEdit ? 'readonly' : 'required' }}
           placeholder="misal: siswa01"
           class="w-full h-11 px-3 rounded-radius-md border {{ $errors->has('username') ? 'border-danger-600' : 'border-neutral-300' }} {{ $isEdit ? 'bg-neutral-50 text-neutral-500' : 'bg-white' }} text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
    @error('username')<p class="mt-1 text-[12px] text-danger-600">{{ $message }}</p>@enderror
    <p class="mt-1 text-[12px] text-neutral-500">Huruf, angka, titik, garis bawah, tanda hubung.</p>
</div>

<div>
    <label for="password" class="block text-[12px] font-medium text-neutral-700 mb-1.5">
        {{ isset($isEdit) && $isEdit ? 'Password baru (opsional)' : 'Password' }}
    </label>
    <div class="relative">
        <input id="password" name="password" type="password"
               {{ isset($isEdit) && $isEdit ? '' : 'required' }} minlength="4" autocomplete="new-password"
               placeholder="minimal 4 karakter"
               class="w-full h-11 px-3 pr-11 rounded-radius-md border {{ $errors->has('password') ? 'border-danger-600' : 'border-neutral-300' }} bg-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
        <button type="button" data-password-toggle="#password"
                class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 text-neutral-500 hover:text-brand-700"
                aria-label="Tampilkan password">
            <x-icon name="eye" class="w-4 h-4"/>
        </button>
    </div>
    @error('password')<p class="mt-1 text-[12px] text-danger-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="password_confirmation" class="block text-[12px] font-medium text-neutral-700 mb-1.5">Konfirmasi password</label>
    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
           placeholder="ulangi password"
           class="w-full h-11 px-3 rounded-radius-md border {{ $errors->has('password_confirmation') ? 'border-danger-600' : 'border-neutral-300' }} bg-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
    @error('password_confirmation')<p class="mt-1 text-[12px] text-danger-600">{{ $message }}</p>@enderror
</div>

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label for="profile" class="block text-[12px] font-medium text-neutral-700 mb-1.5">Profile hotspot (opsional)</label>
        <input id="profile" name="profile" type="text" value="{{ old('profile', $profile ?? '') }}"
               placeholder="default"
               class="w-full h-11 px-3 rounded-radius-md border {{ $errors->has('profile') ? 'border-danger-600' : 'border-neutral-300' }} bg-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
        <p class="mt-1 text-[12px] text-neutral-500">Harus sesuai profile di MikroTik.</p>
    </div>
    <div>
        <label for="limit_uptime" class="block text-[12px] font-medium text-neutral-700 mb-1.5">Batas durasi (opsional)</label>
        <input id="limit_uptime" name="limit_uptime" type="text" value="{{ old('limit_uptime', $limitUptime ?? '') }}"
               placeholder="misal: 1h, 30m, 1d, 1w3d"
               class="w-full h-11 px-3 rounded-radius-md border {{ $errors->has('limit_uptime') ? 'border-danger-600' : 'border-neutral-300' }} bg-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">
        @error('limit_uptime')<p class="mt-1 text-[12px] text-danger-600">{{ $message }}</p>@enderror
        <p class="mt-1 text-[12px] text-neutral-500">Format MikroTik: s (detik), m, h, d, w.</p>
    </div>
</div>

<div>
    <label for="comment" class="block text-[12px] font-medium text-neutral-700 mb-1.5">Keterangan (opsional)</label>
    <textarea id="comment" name="comment" rows="2" placeholder="misal: kelas XI TKJ, voucher harian"
              class="w-full px-3 py-2.5 rounded-radius-md border {{ $errors->has('comment') ? 'border-danger-600' : 'border-neutral-300' }} bg-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-700/40 focus:border-brand-700">{{ old('comment', $comment ?? '') }}</textarea>
    @error('comment')<p class="mt-1 text-[12px] text-danger-600">{{ $message }}</p>@enderror
</div>
