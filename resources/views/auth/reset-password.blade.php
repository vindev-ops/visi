<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi · Supervisi Apps</title>
    @vite(['resources/css/app.css'])
</head>
<body class="grid min-h-screen place-items-center bg-stone-50 px-4 py-10 text-stone-800 antialiased">
    <main class="w-full max-w-md">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-4 grid size-12 place-items-center overflow-hidden rounded-xl bg-white p-1 shadow-sm ring-1 ring-stone-200">
                <img src="{{ asset('rsud.jpeg') }}" alt="Logo RSUD Kepahiang" class="size-full rounded-lg object-cover">
            </div>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-stone-900">Atur ulang kata sandi</h1>
            <p class="mt-2 text-sm text-stone-500">Buat kata sandi baru untuk akun Anda.</p>
        </div>

        <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8" aria-labelledby="reset-password-title">
            <h2 id="reset-password-title" class="sr-only">Formulir kata sandi baru</h2>

            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-stone-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email" class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-3 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @error('email')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-stone-700">Kata sandi baru</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-3 pr-12 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        <button type="button" data-password-toggle="password" aria-label="Tampilkan kata sandi baru" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex items-center rounded-r-xl px-3 text-stone-500 transition hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500">
                            <svg data-show-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12s-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z" /><circle cx="12" cy="12" r="2.75" /></svg>
                            <svg data-hide-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="hidden size-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.58 10.59a2 2 0 0 0 2.83 2.83M9.88 5.24A10.8 10.8 0 0 1 12 5c6.25 0 9.75 7 9.75 7a17 17 0 0 1-3.02 3.63M6.23 6.23C3.72 7.9 2.25 12 2.25 12s3.5 7 9.75 7a10.8 10.8 0 0 0 4.12-.82" /></svg>
                        </button>
                    </div>
                    @error('password')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    <p class="mt-1.5 text-xs leading-5 text-stone-500">Minimal 12 karakter dengan huruf besar, huruf kecil, angka, dan simbol.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-stone-700">Ulangi kata sandi baru</label>
                    <div class="relative">
                        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-3 pr-12 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        <button type="button" data-password-toggle="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi baru" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex items-center rounded-r-xl px-3 text-stone-500 transition hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500">
                            <svg data-show-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12s-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z" /><circle cx="12" cy="12" r="2.75" /></svg>
                            <svg data-hide-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="hidden size-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.58 10.59a2 2 0 0 0 2.83 2.83M9.88 5.24A10.8 10.8 0 0 1 12 5c6.25 0 9.75 7 9.75 7a17 17 0 0 1-3.02 3.63M6.23 6.23C3.72 7.9 2.25 12 2.25 12s3.5 7 9.75 7a10.8 10.8 0 0 0 4.12-.82" /></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">Simpan kata sandi baru</button>
            </form>
        </section>
    </main>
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
                    shouldShowPassword ? 'Sembunyikan kata sandi' : `Tampilkan ${passwordInput.id === 'password' ? 'kata sandi baru' : 'konfirmasi kata sandi baru'}`,
                );
                showIcon.classList.toggle('hidden', shouldShowPassword);
                hideIcon.classList.toggle('hidden', ! shouldShowPassword);
            });
        });
    </script>
</body>
</html>
