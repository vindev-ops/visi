<x-component.sidebar>
    <div class="mb-8">
        <a href="{{ route('master-data.tim.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-stone-500 transition hover:text-violet-700">← Kembali ke Data Tim</a>
        <p class="mb-2 text-sm font-medium text-violet-700">Master Data</p>
        <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Edit Tim</h1>
        <p class="mt-1 text-sm text-stone-500">Perbarui nama tim atau ruangan tempat tim bertugas.</p>
    </div>

    <section class="max-w-full overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="tim-form-title">
        <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
            <h2 id="tim-form-title" class="text-lg font-semibold text-stone-900">Informasi Tim</h2>
            <p class="mt-1 text-sm text-stone-500">Kolom bertanda <span class="text-rose-600">*</span> wajib diisi.</p>
        </div>
        <form method="POST" action="{{ route('master-data.tim.update', $tim) }}" class="space-y-6 px-5 py-6 sm:px-6">
            @csrf
            @method('PUT')
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="nama_tim" class="mb-1.5 block text-sm font-medium text-stone-700">Nama Tim <span class="text-rose-600">*</span></label>
                    <input id="nama_tim" name="nama_tim" type="text" value="{{ old('nama_tim', $tim->nama_tim) }}" required maxlength="255" class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-violet-600 focus:ring-2 focus:ring-violet-100" aria-describedby="nama_tim-error">
                    @error('nama_tim')<p id="nama_tim-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="ruangan_id" class="mb-1.5 block text-sm font-medium text-stone-700">Nama Ruangan <span class="text-rose-600">*</span></label>
                    <select id="ruangan_id" name="ruangan_id" required @disabled($ruanganList->isEmpty()) class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-violet-600 focus:ring-2 focus:ring-violet-100 disabled:cursor-not-allowed disabled:bg-stone-100" aria-describedby="ruangan_id-error">
                        <option value="">Pilih ruangan</option>
                        @foreach ($ruanganList as $ruangan)
                            <option value="{{ $ruangan->id }}" @selected((string) old('ruangan_id', $tim->ruangan_id) === (string) $ruangan->id)>{{ $ruangan->nama_ruangan }} ({{ $ruangan->kode_ruangan }})</option>
                        @endforeach
                    </select>
                    @error('ruangan_id')<p id="ruangan_id-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    @if ($ruanganList->isEmpty())
                        <p class="mt-1.5 text-sm text-amber-700">Belum ada ruangan. <a href="{{ route('master-data.ruangan.create') }}" class="font-semibold underline">Tambahkan ruangan terlebih dahulu.</a></p>
                    @endif
                </div>
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-stone-200 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('master-data.tim.index') }}" class="inline-flex justify-center rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">Batal</a>
                <button type="submit" @disabled($ruanganList->isEmpty()) class="inline-flex justify-center rounded-lg bg-violet-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-800 focus:outline-none focus:ring-2 focus:ring-violet-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:bg-stone-400">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</x-component.sidebar>
