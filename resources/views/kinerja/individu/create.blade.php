<x-component.sidebar>
    <div class="mb-8">
        <a href="{{ route('individu.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-stone-500 transition hover:text-emerald-700">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
            Kembali ke Penilaian Individu
        </a>
        <p class="mb-2 text-sm font-medium text-emerald-700">Kinerja</p>
        <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Input Penilaian Individu</h1>
        <p class="mt-1 text-sm text-stone-500">Isi informasi supervisi dan pilih jawaban untuk setiap indikator.</p>
    </div>

    <form method="POST" action="{{ route('individu.store') }}" data-confirm-action="create" class="space-y-6">
        @csrf
        <section class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="assessment-subject-title">
            <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
                <h2 id="assessment-subject-title" class="text-lg font-semibold text-stone-900">Informasi Penilaian</h2>
                <p class="mt-1 text-sm text-stone-500">Pilih tim terlebih dahulu, lalu pilih pegawai dari tim tersebut.</p>
            </div>
            <div class="grid gap-5 px-5 py-6 sm:grid-cols-2 sm:px-6">
                <div>
                    <label for="tim_id" class="mb-1.5 block text-sm font-medium text-stone-700">Tim <span class="text-rose-600">*</span></label>
                    <select id="tim_id" name="tim_id" required class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" aria-describedby="tim_id-error">
                        <option value="">Pilih tim</option>
                        @foreach ($timList as $tim)
                            <option value="{{ $tim->id }}" @selected((string) old('tim_id') === (string) $tim->id)>{{ $tim->nama_tim }}</option>
                        @endforeach
                    </select>
                    @error('tim_id')<p id="tim_id-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="pegawai_id" class="mb-1.5 block text-sm font-medium text-stone-700">Nama Pegawai <span class="text-rose-600">*</span></label>
                    <select id="pegawai_id" name="pegawai_id" required disabled class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100 disabled:cursor-not-allowed disabled:bg-stone-100" aria-describedby="pegawai_id-error">
                        <option value="">Pilih tim terlebih dahulu</option>
                        @foreach ($pegawaiList as $pegawai)
                            <option value="{{ $pegawai->id }}" data-tim-id="{{ $pegawai->tim_id }}" @selected((string) old('pegawai_id') === (string) $pegawai->id)>{{ $pegawai->nama_pegawai }}</option>
                        @endforeach
                    </select>
                    @error('pegawai_id')<p id="pegawai_id-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    @if ($pegawaiList->isEmpty())
                        <p class="mt-1.5 text-sm text-amber-700">Belum ada pegawai. Tambahkan pegawai dan tetapkan timnya di Master Data.</p>
                    @endif
                </div>
                <div>
                    <label for="nama_supervisor" class="mb-1.5 block text-sm font-medium text-stone-700">Nama Supervisor</label>
                    <input id="nama_supervisor" type="text" value="{{ auth()->user()->name }}" readonly aria-describedby="nama_supervisor-help" class="w-full rounded-lg border border-stone-300 bg-stone-100 px-3.5 py-2.5 text-sm text-stone-700 shadow-sm">
                    <p id="nama_supervisor-help" class="mt-1.5 text-sm text-stone-500">Diambil otomatis dari akun yang sedang login.</p>
                </div>
                <div>
                    <label for="tanggal_supervisi" class="mb-1.5 block text-sm font-medium text-stone-700">Tanggal Supervisi <span class="text-rose-600">*</span></label>
                    <input id="tanggal_supervisi" name="tanggal_supervisi" type="date" value="{{ old('tanggal_supervisi', now()->format('Y-m-d')) }}" required class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" aria-describedby="tanggal_supervisi-error">
                    @error('tanggal_supervisi')<p id="tanggal_supervisi-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="shift_kerja" class="mb-1.5 block text-sm font-medium text-stone-700">Shift Kerja <span class="text-rose-600">*</span></label>
                    <select id="shift_kerja" name="shift_kerja" required class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" aria-describedby="shift_kerja-error">
                        <option value="">Pilih shift</option>
                        @foreach (['Pagi', 'Siang', 'Malam'] as $shift)
                            <option value="{{ $shift }}" @selected(old('shift_kerja') === $shift)>{{ $shift }}</option>
                        @endforeach
                    </select>
                    @error('shift_kerja')<p id="shift_kerja-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="jam_kedatangan" class="mb-1.5 block text-sm font-medium text-stone-700">Jam Kedatangan <span class="text-rose-600">*</span></label>
                    <input id="jam_kedatangan" name="jam_kedatangan" type="time" value="{{ old('jam_kedatangan') }}" required class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" aria-describedby="jam_kedatangan-error">
                    @error('jam_kedatangan')<p id="jam_kedatangan-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="jam_kepulangan" class="mb-1.5 block text-sm font-medium text-stone-700">Jam Kepulangan <span class="text-rose-600">*</span></label>
                    <input id="jam_kepulangan" name="jam_kepulangan" type="time" value="{{ old('jam_kepulangan') }}" required class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" aria-describedby="jam_kepulangan-error">
                    @error('jam_kepulangan')<p id="jam_kepulangan-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="indicators-title">
            <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
                <h2 id="indicators-title" class="text-lg font-semibold text-stone-900">Indikator Penilaian</h2>
                <p class="mt-1 text-sm text-stone-500">Skor akhir dihitung dengan metode Weighted Sum Model pada skala 0 sampai 100.</p>
            </div>
            <aside class="border-b border-stone-200 bg-emerald-50/60 px-5 py-5 sm:px-6" aria-labelledby="score-formula-title">
                <h3 id="score-formula-title" class="text-sm font-semibold text-emerald-950">Cara menghitung skor akhir</h3>
                <div class="mt-3 grid gap-3 text-sm leading-6 text-stone-700 lg:grid-cols-2">
                    <p class="rounded-lg bg-white/80 px-4 py-3">
                        <span class="block font-medium text-stone-900">1. Normalisasi setiap indikator</span>
                        Skor indikator = (nilai yang dipilih ÷ target indikator) × 100. Nilai maksimalnya 100.
                    </p>
                    <p class="rounded-lg bg-white/80 px-4 py-3">
                        <span class="block font-medium text-stone-900">2. Hitung skor akhir</span>
                        Skor akhir = jumlah (skor indikator × bobot). Tujuh indikator memiliki bobot sama, yaitu 100% ÷ 7 = 14,2857% per indikator.
                    </p>
                </div>
                <p class="mt-3 text-xs leading-5 text-stone-600">
                    Target kebersihan dan kerapian pakaian adalah 10; target enam indikator lainnya adalah 5. Contoh: nilai kebersihan 8 dari target 10 menghasilkan skor indikator 80, lalu menyumbang sekitar 11,43 poin ke skor akhir. Kontribusi tiap indikator dibulatkan dua desimal, lalu skor akhir dibatasi maksimal 100.
                </p>
            </aside>
            <div class="grid gap-5 px-5 py-6 sm:grid-cols-2 sm:px-6">
                @php
                    $indicators = [
                        'kebersihan_kerapian' => [
                            'label' => 'Kebersihan dan Kerapian Pakaian',
                            'options' => array_combine(range(1, 10), range(1, 10)),
                        ],
                        'atribut_seragam' => [
                            'label' => 'Kelengkapan Atribut Seragam',
                            'options' => [5 => 'Lengkap', 1 => 'Tidak lengkap'],
                        ],
                        'pelayanan_prima' => ['label' => 'Kepatuhan Terhadap Standar Ultimate Service', 'options' => array_combine(range(1, 5), range(1, 5))],
                        'kebersihan_tangan' => ['label' => 'Kepatuhan Hand Hygiene', 'options' => [5 => 'Ya', 1 => 'Tidak']],
                        'kepatuhan_apd' => ['label' => 'Kepatuhan Penggunaan APD', 'options' => [5 => 'Ya', 1 => 'Tidak']],
                        'tindakan_sop' => ['label' => 'Kepatuhan Terhadap SOP Tindakan Dalam Melakukan Tindakan', 'options' => [5 => 'Ya', 1 => 'Tidak']],
                        'komunikasi_sop' => ['label' => 'Kepatuhan Terhadap SOP Komunikasi Efektif', 'options' => [5 => 'Ya', 1 => 'Tidak']],
                    ];
                @endphp
                @foreach ($indicators as $field => $indicator)
                    <div>
                        <label for="{{ $field }}" class="mb-1.5 block text-sm font-medium text-stone-700">{{ $indicator['label'] }} <span class="text-rose-600">*</span></label>
                        <select id="{{ $field }}" name="{{ $field }}" required class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" aria-describedby="{{ $field }}-error">
                            <option value="">Pilih jawaban</option>
                            @foreach ($indicator['options'] as $value => $label)
                                <option value="{{ $value }}" @selected((string) old($field) === (string) $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error($field)<p id="{{ $field }}-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-stone-200 px-5 py-5 sm:flex-row sm:justify-end sm:px-6">
                <a href="{{ route('individu.index') }}" class="inline-flex justify-center rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">Batal</a>
                <button type="submit" @disabled($timList->isEmpty() || $pegawaiList->isEmpty()) class="inline-flex justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:bg-stone-400">Simpan Penilaian</button>
            </div>
        </section>
    </form>

    <script>
        const timSelect = document.getElementById('tim_id');
        const pegawaiSelect = document.getElementById('pegawai_id');
        const pegawaiOptions = Array.from(pegawaiSelect.options).filter((option) => option.dataset.timId);

        const filterPegawaiByTim = () => {
            const selectedTimId = timSelect.value;

            pegawaiOptions.forEach((option) => {
                const matchesTim = option.dataset.timId === selectedTimId;
                option.hidden = !matchesTim;
                option.disabled = !matchesTim;
            });

            if (pegawaiSelect.selectedOptions[0]?.disabled) {
                pegawaiSelect.value = '';
            }

            pegawaiSelect.disabled = !selectedTimId || !pegawaiOptions.some((option) => option.dataset.timId === selectedTimId);
        };

        timSelect.addEventListener('change', filterPegawaiByTim);
        filterPegawaiByTim();
    </script>
</x-component.sidebar>
