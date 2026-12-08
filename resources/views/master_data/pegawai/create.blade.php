<x-component.sidebar>
    <div class="mb-8">
        <a href="{{ route('master-data.pegawai.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-stone-500 transition hover:text-emerald-700">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
            </svg>
            Kembali ke Data Pegawai
        </a>
        <p class="mb-2 text-sm font-medium text-emerald-700">Master Data</p>
        <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Tambah Pegawai</h1>
        <p class="mt-1 text-sm text-stone-500">Isi data sesuai informasi pada database pegawai.</p>
    </div>

    <section class="max-w-full overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="pegawai-form-title">
        <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
            <h2 id="pegawai-form-title" class="text-lg font-semibold text-stone-900">Informasi Pegawai</h2>
            <p class="mt-1 text-sm text-stone-500">Kolom bertanda <span class="text-rose-600">*</span> wajib diisi.</p>
        </div>

        <form method="POST" action="{{ route('master-data.pegawai.store') }}" data-confirm-action="create" class="space-y-6 px-5 py-6 sm:px-6">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="nama_pegawai" class="mb-1.5 block text-sm font-medium text-stone-700">Nama Pegawai <span class="text-rose-600">*</span></label>
                    <input id="nama_pegawai" name="nama_pegawai" type="text" value="{{ old('nama_pegawai') }}" required maxlength="255" autocomplete="name" class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="Masukkan nama pegawai">
                    @error('nama_pegawai')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ruangan_id" class="mb-1.5 block text-sm font-medium text-stone-700">Ruangan <span class="text-rose-600">*</span></label>
                    <select id="ruangan_id" name="ruangan_id" required @disabled($ruanganList->isEmpty()) class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100 disabled:cursor-not-allowed disabled:bg-stone-100" aria-describedby="ruangan_id-error">
                        <option value="">Pilih ruangan</option>
                        @foreach ($ruanganList as $ruangan)
                            <option value="{{ $ruangan->id }}" @selected((string) old('ruangan_id') === (string) $ruangan->id)>{{ $ruangan->nama_ruangan }} ({{ $ruangan->kode_ruangan }})</option>
                        @endforeach
                    </select>
                    @error('ruangan_id')
                        <p id="ruangan_id-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                    @if ($ruanganList->isEmpty())
                        <p class="mt-1.5 text-sm text-amber-700">Belum ada ruangan. <a href="{{ route('master-data.ruangan.create') }}" class="font-semibold underline">Tambahkan ruangan terlebih dahulu.</a></p>
                    @endif
                </div>

                <div>
                    <label for="tim_id" class="mb-1.5 block text-sm font-medium text-stone-700">Tim <span class="text-rose-600">*</span></label>
                    <select id="tim_id" name="tim_id" required disabled class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100 disabled:cursor-not-allowed disabled:bg-stone-100" aria-describedby="tim_id-error">
                        <option value="">Pilih ruangan terlebih dahulu</option>
                        @foreach ($timList as $tim)
                            <option value="{{ $tim->id }}" data-ruangan-id="{{ $tim->ruangan_id }}" @selected((string) old('tim_id') === (string) $tim->id)>{{ $tim->nama_tim }} — {{ $tim->ruangan->nama_ruangan }}</option>
                        @endforeach
                    </select>
                    @error('tim_id')
                        <p id="tim_id-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                    @if ($timList->isEmpty())
                        <p class="mt-1.5 text-sm text-amber-700">Belum ada tim. <a href="{{ route('master-data.tim.create') }}" class="font-semibold underline">Tambahkan tim terlebih dahulu.</a></p>
                    @else
                        <p id="tim-ruangan-empty" class="mt-1.5 hidden text-sm text-amber-700">Belum ada tim untuk ruangan ini. <a href="{{ route('master-data.tim.create') }}" class="font-semibold underline">Tambahkan tim.</a></p>
                    @endif
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-stone-200 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('master-data.pegawai.index') }}" class="inline-flex justify-center rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">Batal</a>
                <button type="submit" @disabled($ruanganList->isEmpty() || $timList->isEmpty()) class="inline-flex justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:bg-stone-400">Simpan Pegawai</button>
            </div>
        </form>
    </section>

    <script>
        const ruanganSelect = document.getElementById('ruangan_id');
        const timSelect = document.getElementById('tim_id');
        const timOptions = Array.from(timSelect.options).filter((option) => option.dataset.ruanganId);
        const timRuanganEmpty = document.getElementById('tim-ruangan-empty');

        const filterTimByRuangan = () => {
            const selectedRuanganId = ruanganSelect.value;

            timOptions.forEach((option) => {
                const isRuanganMatch = option.dataset.ruanganId === selectedRuanganId;

                option.hidden = !isRuanganMatch;
                option.disabled = !isRuanganMatch;
            });

            if (timSelect.selectedOptions[0]?.disabled) {
                timSelect.value = '';
            }

            const hasTimForRuangan = timOptions.some((option) => option.dataset.ruanganId === selectedRuanganId);

            timSelect.disabled = !selectedRuanganId || !hasTimForRuangan;
            timRuanganEmpty?.classList.toggle('hidden', !selectedRuanganId || hasTimForRuangan);
        };

        ruanganSelect.addEventListener('change', filterTimByRuangan);
        filterTimByRuangan();
    </script>
</x-component.sidebar>
