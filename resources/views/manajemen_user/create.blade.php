<x-component.sidebar>
    <div class="mb-8">
        <a href="{{ route('manajemen-user.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-stone-500 transition hover:text-emerald-700">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
            Kembali ke Daftar User
        </a>
        <p class="mb-2 text-sm font-medium text-emerald-700">Manajemen User</p>
        <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Tambah User</h1>
        <p class="mt-1 text-sm text-stone-500">Buat akun internal dengan peran dan kata sandi awal.</p>
    </div>

    <section class="max-w-full overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="user-form-title">
        <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
            <h2 id="user-form-title" class="text-lg font-semibold text-stone-900">Informasi Akun</h2>
            <p class="mt-1 text-sm text-stone-500">Kata sandi akan disimpan dalam bentuk hash.</p>
        </div>

        <form method="POST" action="{{ route('manajemen-user.store') }}" data-confirm-action="create" class="space-y-6 px-5 py-6 sm:px-6">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-stone-700">Nama <span class="text-rose-600">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="255" autocomplete="name" class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="Nama pengguna">
                    @error('name')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-stone-700">Email <span class="text-rose-600">*</span></label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="nama@contoh.com">
                    @error('email')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="role" class="mb-1.5 block text-sm font-medium text-stone-700">Peran <span class="text-rose-600">*</span></label>
                    <select id="role" name="role" required class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        <option value="petugas" @selected(old('role', 'petugas') === 'petugas')>Petugas</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    </select>
                    @error('role')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs leading-5 text-stone-500">Kata sandi minimal 12 karakter dan harus mengandung huruf besar, huruf kecil, angka, serta simbol.</p>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-stone-700">Kata sandi awal <span class="text-rose-600">*</span></label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 pr-12 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        <button type="button" data-password-toggle="password" aria-label="Tampilkan kata sandi awal" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex items-center rounded-r-lg px-3 text-stone-500 transition hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500">
                            <svg data-show-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12s-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z" /><circle cx="12" cy="12" r="2.75" /></svg>
                            <svg data-hide-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="hidden size-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.58 10.59a2 2 0 0 0 2.83 2.83M9.88 5.24A10.8 10.8 0 0 1 12 5c6.25 0 9.75 7 9.75 7a17 17 0 0 1-3.02 3.63M6.23 6.23C3.72 7.9 2.25 12 2.25 12s3.5 7 9.75 7a10.8 10.8 0 0 0 4.12-.82" /></svg>
                        </button>
                    </div>
                    @error('password')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-stone-700">Ulangi kata sandi <span class="text-rose-600">*</span></label>
                    <div class="relative">
                        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 pr-12 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        <button type="button" data-password-toggle="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex items-center rounded-r-lg px-3 text-stone-500 transition hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500">
                            <svg data-show-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12s-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z" /><circle cx="12" cy="12" r="2.75" /></svg>
                            <svg data-hide-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="hidden size-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.58 10.59a2 2 0 0 0 2.83 2.83M9.88 5.24A10.8 10.8 0 0 1 12 5c6.25 0 9.75 7 9.75 7a17 17 0 0 1-3.02 3.63M6.23 6.23C3.72 7.9 2.25 12 2.25 12s3.5 7 9.75 7a10.8 10.8 0 0 0 4.12-.82" /></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-stone-200 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('manajemen-user.index') }}" class="inline-flex justify-center rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">Batal</a>
                <button type="submit" class="inline-flex justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">Buat Akun</button>
            </div>
        </form>
    </section>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((toggleButton) => {
            const passwordInput = document.getElementById(toggleButton.dataset.passwordToggle);
            const showIcon = toggleButton.querySelector('[data-show-icon]');
            const hideIcon = toggleButton.querySelector('[data-hide-icon]');

            toggleButton.addEventListener('click', () => {
                const shouldShowPassword = passwordInput.type === 'password';

                passwordInput.type = shouldShowPassword ? 'text' : 'password';
                toggleButton.setAttribute('aria-pressed', String(shouldShowPassword));
                toggleButton.setAttribute(
                    'aria-label',
                    shouldShowPassword ? 'Sembunyikan kata sandi' : `Tampilkan ${passwordInput.id === 'password' ? 'kata sandi awal' : 'konfirmasi kata sandi'}`,
                );
                showIcon.classList.toggle('hidden', shouldShowPassword);
                hideIcon.classList.toggle('hidden', ! shouldShowPassword);
            });
        });
    </script>
</x-component.sidebar>
