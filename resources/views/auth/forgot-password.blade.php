<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi · Supervisi Apps</title>
    @vite(['resources/css/app.css'])
</head>
<body class="grid min-h-screen place-items-center bg-stone-50 px-4 py-10 text-stone-800 antialiased">
    <main class="w-full max-w-md">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-4 grid size-12 place-items-center overflow-hidden rounded-xl bg-white p-1 shadow-sm ring-1 ring-stone-200">
                <img src="{{ asset('rsud.jpeg') }}" alt="Logo RSUD Kepahiang" class="size-full rounded-lg object-cover">
            </div>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-stone-900">Lupa kata sandi?</h1>
            <p class="mt-2 text-sm text-stone-500">Masukkan email akun Anda. Jika terdaftar, kami akan mengirim tautan untuk membuat kata sandi baru.</p>
        </div>

        <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8" aria-labelledby="forgot-password-title">
            <h2 id="forgot-password-title" class="sr-only">Permintaan reset kata sandi</h2>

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

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-stone-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-3 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="Masukkan email">
                </div>

                <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">Kirim tautan reset</button>
            </form>
        </section>

        <p class="mt-5 text-center text-sm"><a href="{{ route('login') }}" class="font-medium text-emerald-700 underline-offset-4 hover:underline">Kembali ke halaman masuk</a></p>
    </main>
</body>
</html>
