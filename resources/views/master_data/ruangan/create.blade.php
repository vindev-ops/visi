<x-component.sidebar>
    <div class="mb-8">
        <a href="{{ route('master-data.ruangan.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-stone-500 transition hover:text-emerald-700">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
            Kembali ke Data Ruangan
        </a>
        <p class="mb-2 text-sm font-medium text-emerald-700">Master Data</p>
        <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Tambah Ruangan</h1>
        <p class="mt-1 text-sm text-stone-500">Isi informasi ruangan yang akan digunakan.</p>
    </div>

    <section class="max-w-full overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="ruangan-form-title">
        <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
            <h2 id="ruangan-form-title" class="text-lg font-semibold text-stone-900">Informasi Ruangan</h2>
            <p class="mt-1 text-sm text-stone-500">Kolom bertanda <span class="text-rose-600">*</span> wajib diisi.</p>
        </div>
        <form method="POST" action="{{ route('master-data.ruangan.store') }}" data-confirm-action="create" class="space-y-6 px-5 py-6 sm:px-6">
            @csrf
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="kode_ruangan" class="mb-1.5 block text-sm font-medium text-stone-700">Kode Ruangan <span class="text-rose-600">*</span></label>
                    <input id="kode_ruangan" name="kode_ruangan" type="text" value="{{ old('kode_ruangan') }}" required maxlength="255" class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="Contoh: RG-001" aria-describedby="kode_ruangan-error">
                    @error('kode_ruangan')<p id="kode_ruangan-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="nama_ruangan" class="mb-1.5 block text-sm font-medium text-stone-700">Nama Ruangan <span class="text-rose-600">*</span></label>
                    <input id="nama_ruangan" name="nama_ruangan" type="text" value="{{ old('nama_ruangan') }}" required maxlength="255" class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="Masukkan nama ruangan" aria-describedby="nama_ruangan-error">
                    @error('nama_ruangan')<p id="nama_ruangan-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="keterangan" class="mb-1.5 block text-sm font-medium text-stone-700">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" rows="3" maxlength="2000" class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="Keterangan tambahan (opsional)" aria-describedby="keterangan-error">{{ old('keterangan') }}</textarea>
                    @error('keterangan')<p id="keterangan-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-stone-200 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('master-data.ruangan.index') }}" class="inline-flex justify-center rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">Batal</a>
                <button type="submit" class="inline-flex justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">Simpan Ruangan</button>
            </div>
        </form>
    </section>
</x-component.sidebar>
