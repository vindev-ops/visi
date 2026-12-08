<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk · Supervisi Apps</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-800 antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
        <aside class="relative hidden overflow-hidden bg-emerald-950 px-12 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-20">
            <div class="absolute -right-28 -top-28 size-96 rounded-full border border-white/10"></div>
            <div class="absolute -right-12 -top-12 size-64 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-40 -left-32 size-96 rounded-full bg-emerald-800/40 blur-3xl"></div>

            <div class="relative flex items-center gap-4">
                <div class="grid size-14 shrink-0 place-items-center overflow-hidden rounded-2xl bg-white p-1.5 shadow-lg shadow-emerald-950/20">
                    <img src="{{ asset('rsud.jpeg') }}" alt="Logo RSUD Kepahiang" class="size-full rounded-xl object-cover">
                </div>
                <div>
                    <p class="text-sm font-semibold tracking-wide text-white">RSUD Kepahiang</p>
                    <p class="mt-0.5 text-xs text-emerald-200">Sistem Supervisi</p>
                </div>
            </div>

            <div class="relative max-w-xl py-16">
                <span class="mb-6 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/5 px-3 py-1.5 text-xs font-medium tracking-wide text-emerald-100">
                    <span class="size-1.5 rounded-full bg-emerald-300"></span>
                    PLATFORM MANAJEMEN KINERJA
                </span>
                <h1 class="text-4xl font-semibold leading-tight tracking-tight xl:text-5xl">Tingkatkan mutu layanan melalui supervisi yang terarah.</h1>
                <p class="mt-6 max-w-lg text-base leading-7 text-emerald-100/75">Kelola pemantauan dan evaluasi kinerja tenaga kesehatan dalam satu sistem yang terintegrasi.</p>
                <div class="mt-10 flex items-center gap-3 text-sm text-emerald-100/70">
                    <span class="grid size-9 place-items-center rounded-full bg-emerald-800 text-emerald-100" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.25 4.25L19 7" /></svg>
                    </span>
                    Pencatatan supervisi yang mudah dan terstruktur
                </div>
            </div>

            <p class="relative text-xs text-emerald-200/60">&copy; {{ now()->year }} RSUD Kepahiang · Supervisi Apps</p>
        </aside>

        <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-10 lg:px-12">
            <div class="w-full max-w-md">
                <div class="mb-8 lg:hidden">
                    <div class="flex items-center gap-3">
                        <div class="grid size-12 place-items-center overflow-hidden rounded-xl bg-white p-1 shadow-sm ring-1 ring-stone-200">
                            <img src="{{ asset('rsud.jpeg') }}" alt="Logo RSUD Kepahiang" class="size-full rounded-lg object-cover">
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-stone-900">RSUD Kepahiang</p>
                            <p class="text-xs text-stone-500">Sistem Supervisi</p>
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <p class="mb-2 text-sm font-semibold text-emerald-700">Selamat datang</p>
                    <h2 class="text-3xl font-bold tracking-tight text-stone-900">Masuk ke akun Anda</h2>
                    <p class="mt-2 text-sm leading-6 text-stone-500">Gunakan akun yang telah didaftarkan oleh administrator.</p>
                </div>

                <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm shadow-stone-200/60 sm:p-8" aria-labelledby="login-form-title">
            <h2 id="login-form-title" class="sr-only">Formulir masuk</h2>

            @if (session('status'))
                <div role="status" class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-stone-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" inputmode="email" class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-3 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="Masukkan email" aria-describedby="email-error">
                    @error('email')
                        <p id="email-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-stone-700">Kata sandi</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-3 pr-12 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="Masukkan kata sandi">
                        <button id="toggle-password" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex items-center rounded-r-xl px-3 text-stone-500 transition hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500">
                            <svg id="show-password-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12s-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z" />
                                <circle cx="12" cy="12" r="2.75" />
                            </svg>
                            <svg id="hide-password-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="hidden size-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.58 10.59a2 2 0 0 0 2.83 2.83M9.88 5.24A10.8 10.8 0 0 1 12 5c6.25 0 9.75 7 9.75 7a17 17 0 0 1-3.02 3.63M6.23 6.23C3.72 7.9 2.25 12 2.25 12s3.5 7 9.75 7a10.8 10.8 0 0 0 4.12-.82" />
                            </svg>
                        </button>
                    </div>
                    <div class="mt-2 text-right">
                        <a href="{{ route('password.request') }}" class="text-sm font-medium text-emerald-700 underline-offset-4 hover:underline">Lupa kata sandi?</a>
                    </div>
                </div>

                <label for="remember" class="flex items-center gap-2 text-sm text-stone-600">
                    <input id="remember" name="remember" type="checkbox" value="1" class="size-4 rounded border-stone-300 text-emerald-600 focus:ring-emerald-500">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                    Masuk
                </button>
            </form>
                </section>

                <p class="mt-6 text-center text-xs leading-5 text-stone-500">Akses hanya untuk pengguna yang berwenang. Hubungi administrator jika Anda belum memiliki akun.</p>
                <p class="mt-8 text-center text-xs text-stone-400 lg:hidden">&copy; {{ now()->year }} RSUD Kepahiang · Supervisi Apps</p>
            </div>
        </section>
    </main>
    <script>
        const passwordInput = document.getElementById('password');
        const togglePasswordButton = document.getElementById('toggle-password');
        const showPasswordIcon = document.getElementById('show-password-icon');
        const hidePasswordIcon = document.getElementById('hide-password-icon');

        togglePasswordButton.addEventListener('click', () => {
            const shouldShowPassword = passwordInput.type === 'password';

            passwordInput.type = shouldShowPassword ? 'text' : 'password';
            togglePasswordButton.setAttribute('aria-pressed', String(shouldShowPassword));
            togglePasswordButton.setAttribute('aria-label', shouldShowPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            showPasswordIcon.classList.toggle('hidden', shouldShowPassword);
            hidePasswordIcon.classList.toggle('hidden', ! shouldShowPassword);
        });
    </script>
</body>
</html>
