<x-component.sidebar>
    <div class="mb-8">
        <a href="{{ route('ruangan.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-stone-500 transition hover:text-emerald-700">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
            Kembali ke Kinerja Ruangan
        </a>
        <p class="mb-2 text-sm font-medium text-emerald-700">Kinerja</p>
        <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Input Penilaian Kinerja</h1>
        <p class="mt-1 text-sm text-stone-500">Isi informasi ruangan dan jumlah capaian untuk setiap indikator supervisi.</p>
    </div>

    <form method="POST" action="{{ route('ruangan.store') }}" data-confirm-action="create" class="space-y-6">
        @csrf

        <section class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="ruangan-info-title">
            <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
                <h2 id="ruangan-info-title" class="text-lg font-semibold text-stone-900">Informasi Supervisi Ruangan</h2>
                <p class="mt-1 text-sm text-stone-500">Pilih tanggal dan ruangan supervisi.</p>
            </div>
            <div class="grid gap-5 px-5 py-6 sm:grid-cols-2 lg:grid-cols-3 sm:px-6">
                <div>
                    <label for="tanggal_supervisi" class="mb-1.5 block text-sm font-medium text-stone-700">Tanggal <span class="text-rose-600">*</span></label>
                    <input id="tanggal_supervisi" name="tanggal_supervisi" type="date" value="{{ old('tanggal_supervisi', now()->format('Y-m-d')) }}" required class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" aria-describedby="tanggal_supervisi-error">
                    @error('tanggal_supervisi')<p id="tanggal_supervisi-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="ruangan_id" class="mb-1.5 block text-sm font-medium text-stone-700">Nama Ruangan <span class="text-rose-600">*</span></label>
                    <select id="ruangan_id" name="ruangan_id" required @disabled($ruanganList->isEmpty()) class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100 disabled:cursor-not-allowed disabled:bg-stone-100" aria-describedby="ruangan_id-error">
                        <option value="">Pilih ruangan</option>
                        @foreach ($ruanganList as $ruangan)
                            <option value="{{ $ruangan->id }}" @selected((string) old('ruangan_id') === (string) $ruangan->id)>{{ $ruangan->nama_ruangan }} ({{ $ruangan->kode_ruangan }})</option>
                        @endforeach
                    </select>
                    @error('ruangan_id')<p id="ruangan_id-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    @if ($ruanganList->isEmpty())
                        <p class="mt-1.5 text-sm text-amber-700">Belum ada ruangan. Tambahkan data ruangan terlebih dahulu di Master Data.</p>
                    @endif
                </div>

                <div>
                    <label for="nama_supervisor" class="mb-1.5 block text-sm font-medium text-stone-700">Nama Supervisor</label>
                    <input id="nama_supervisor" type="text" value="{{ auth()->user()->name }}" readonly aria-describedby="nama_supervisor-help" class="w-full rounded-lg border border-stone-300 bg-stone-100 px-3.5 py-2.5 text-sm text-stone-700 shadow-sm">
                    <p id="nama_supervisor-help" class="mt-1.5 text-sm text-stone-500">Diambil otomatis dari akun yang sedang login.</p>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="ruangan-indicators-title">
            <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
                <h2 id="ruangan-indicators-title" class="text-lg font-semibold text-stone-900">Indikator Penilaian Ruangan</h2>
                <p class="mt-1 text-sm text-stone-500">Skor akhir dihitung dari persentase capaian indikator pada skala 0 sampai 100.</p>
            </div>
            <aside class="border-b border-stone-200 bg-emerald-50/60 px-5 py-5 sm:px-6" aria-labelledby="ruangan-score-formula-title">
                <h3 id="ruangan-score-formula-title" class="text-sm font-semibold text-emerald-950">Cara menghitung skor akhir</h3>
                <div class="mt-3 grid gap-3 text-sm leading-6 text-stone-700 lg:grid-cols-2">
                    <p class="rounded-lg bg-white/80 px-4 py-3">
                        <span class="block font-medium text-stone-900">1. Capaian indikator pasien</span>
                        Enam indikator kepatuhan pasien dibandingkan terhadap <strong>Jumlah Pasien</strong>: (jumlah capaian ÷ jumlah pasien) × 100, maksimal 100.
                    </p>
                    <p class="rounded-lg bg-white/80 px-4 py-3">
                        <span class="block font-medium text-stone-900">2. Komunikasi efektif &amp; skor akhir</span>
                        Komunikasi efektif dihitung dari (komunikasi efektif ÷ komunikasi PPA yang diamati) × 100. Skor akhir adalah rata-rata dari seluruh indikator yang memiliki pembanding &gt; 0.
                    </p>
                </div>
            </aside>
            <div class="grid gap-5 px-5 py-6 sm:grid-cols-2 sm:px-6">
                @php
                    $indicatorFields = [
                        'jumlah_pasien' => 'Jumlah Pasien',
                        'tempat_tidur_tersedia' => 'Tempat Tidur yang Tersedia',
                        'jumlah_rekam_medis_24_jam' => 'Jumlah Rekam Medis dalam 24 Jam',
                        'jumlah_asesmen_awal_keperawatan' => 'Jumlah Rekam Medis Asesmen Awal Keperawatan <6 Jam',
                        'jumlah_kepatuhan_ews' => 'Jumlah Kepatuhan EWS',
                        'jumlah_discharge_planning' => 'Jumlah Pasien Discharge Planning Sejak Awal Masuk H+1',
                        'jumlah_gelang_identitas' => 'Jumlah Pasien yang Memiliki Gelang Identitas',
                        'jumlah_komunikasi_ppa_diamati' => 'Jumlah Komunikasi PPA yang Diamati',
                        'jumlah_komunikasi_efektif' => 'Jumlah Komunikasi Efektif Sesuai Standar',
                        'jumlah_asesmen_ulang_resiko_jatuh' => 'Jumlah Asesmen Ulang pada Pasien Risiko Jatuh',
                    ];
                @endphp
                @foreach ($indicatorFields as $field => $label)
                    <div>
                        <label for="{{ $field }}" class="mb-1.5 block text-sm font-medium text-stone-700">{{ $label }} <span class="text-rose-600">*</span></label>
                        <input id="{{ $field }}" name="{{ $field }}" type="number" min="0" step="1" value="{{ old($field) }}" required placeholder="0" class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" aria-describedby="{{ $field }}-error">
                        @error($field)<p id="{{ $field }}-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-stone-200 px-5 py-5 sm:flex-row sm:justify-end sm:px-6">
                <a href="{{ route('ruangan.index') }}" class="inline-flex justify-center rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">Batal</a>
                <button type="submit" @disabled($ruanganList->isEmpty()) class="inline-flex justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:bg-stone-400">Simpan Penilaian</button>
            </div>
        </section>
    </form>
</x-component.sidebar>
