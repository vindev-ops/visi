<x-component.sidebar>
    @php
        $predicateStyles = [
            'Sangat Baik' => [
                'range' => '91–100',
                'badgeClasses' => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20',
            ],
            'Baik' => [
                'range' => '76–<91',
                'badgeClasses' => 'bg-sky-100 text-sky-800 ring-sky-600/20',
            ],
            'Cukup' => [
                'range' => '61–<76',
                'badgeClasses' => 'bg-amber-100 text-amber-800 ring-amber-600/20',
            ],
            'Kurang' => [
                'range' => '≤60',
                'badgeClasses' => 'bg-rose-100 text-rose-800 ring-rose-600/20',
            ],
        ];
        $hasActiveFilters = $search !== '' || $tanggalDari !== null || $tanggalSampai !== null;
    @endphp

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-medium text-emerald-700">Kinerja</p>
            <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Penilaian Kinerja</h1>
            <p class="mt-1 text-sm text-stone-500">Daftar hasil penilaian supervisi kinerja ruangan.</p>
        </div>
        <a href="{{ route('ruangan.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" /></svg>
            Input Penilaian
        </a>
    </div>

    <section class="mb-6 rounded-xl border border-emerald-100 bg-emerald-50/70 p-5" aria-labelledby="predicate-guide-title">
        <h2 id="predicate-guide-title" class="text-sm font-semibold text-emerald-900">Keterangan Predikat Kinerja</h2>
        <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($predicateStyles as $label => $meta)
                <div class="flex items-center justify-between gap-3 rounded-lg bg-white/90 px-3 py-2">
                    <dt>
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $meta['badgeClasses'] }}">{{ $label }}</span>
                    </dt>
                    <dd class="font-medium tabular-nums text-stone-700">{{ $meta['range'] }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="ruangan-assessment-list-title">
        <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
            <h2 id="ruangan-assessment-list-title" class="text-lg font-semibold text-stone-900">Riwayat Penilaian Ruangan</h2>
            <p class="mt-1 text-sm text-stone-500">Penilaian tersimpan: {{ $kinerjaList->total() }}.</p>
            <form method="GET" action="{{ route('ruangan.index') }}" class="mt-4" aria-label="Pencarian dan filter tanggal kinerja ruangan">
                <div class="flex flex-col gap-2.5 lg:flex-row lg:items-center">
                    <div class="min-w-0 flex-1">
                        <label for="ruangan-search" class="sr-only">Cari penilaian ruangan</label>
                        <input id="ruangan-search" name="search" type="search" value="{{ $search }}" maxlength="100" placeholder="Cari nama ruangan, kode ruangan, atau supervisor..." class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    </div>
                    <div class="flex flex-wrap items-center gap-2 rounded-lg border border-stone-300 bg-white px-3 py-1.5 shadow-sm focus-within:border-emerald-600 focus-within:ring-2 focus-within:ring-emerald-100">
                        <label for="tanggal_dari" class="sr-only">Tanggal Dari</label>
                        <input id="tanggal_dari" name="tanggal_dari" type="date" value="{{ $tanggalDari }}" aria-label="Tanggal Dari" class="min-w-0 flex-1 bg-transparent py-1 text-sm text-stone-900 outline-none sm:flex-none">
                        <span class="text-xs font-medium text-stone-400">s/d</span>
                        <label for="tanggal_sampai" class="sr-only">Tanggal Sampai</label>
                        <input id="tanggal_sampai" name="tanggal_sampai" type="date" value="{{ $tanggalSampai }}" aria-label="Tanggal Sampai" aria-describedby="tanggal_sampai-error" class="min-w-0 flex-1 bg-transparent py-1 text-sm text-stone-900 outline-none sm:flex-none">
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <button type="submit" class="inline-flex flex-1 justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 lg:flex-none">Cari</button>
                        @if ($hasActiveFilters)
                            <a href="{{ route('ruangan.index') }}" class="inline-flex flex-1 justify-center rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50 lg:flex-none">Reset</a>
                        @endif
                    </div>
                </div>
                @error('tanggal_sampai')<p id="tanggal_sampai-error" class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </form>
        </div>

        @if ($kinerjaList->isEmpty())
            <div class="px-5 py-14 text-center sm:px-6">
                <span class="mx-auto mb-4 grid size-12 place-items-center rounded-full bg-emerald-50 text-emerald-700" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7.5h8M8 11.5h8m-8 4h5M6.75 3.75h10.5A1.75 1.75 0 0 1 19 5.5v13a1.75 1.75 0 0 1-1.75 1.75H6.75A1.75 1.75 0 0 1 5 18.5v-13a1.75 1.75 0 0 1 1.75-1.75Z" /></svg>
                </span>
                <h3 class="text-sm font-semibold text-stone-900">{{ $hasActiveFilters ? 'Penilaian ruangan tidak ditemukan' : 'Belum ada penilaian ruangan' }}</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-stone-500">{{ $hasActiveFilters ? 'Coba ubah atau reset filter untuk melihat penilaian lainnya.' : 'Penilaian kinerja ruangan yang disimpan akan muncul di halaman ini.' }}</p>
                @if ($hasActiveFilters)
                    <a href="{{ route('ruangan.index') }}" class="mt-4 inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-900">Reset filter</a>
                @else
                    <a href="{{ route('ruangan.create') }}" class="mt-4 inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-900">Buat penilaian pertama</a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium sm:px-6">Tanggal</th>
                            <th scope="col" class="px-5 py-3 font-medium">Ruangan</th>
                            <th scope="col" class="px-5 py-3 font-medium">Supervisor</th>
                            <th scope="col" class="px-5 py-3 font-medium">Pasien / TT</th>
                            <th scope="col" class="px-5 py-3 font-medium">RM 24 Jam</th>
                            <th scope="col" class="px-5 py-3 font-medium">Asesmen &lt;6 Jam</th>
                            <th scope="col" class="px-5 py-3 font-medium">EWS</th>
                            <th scope="col" class="px-5 py-3 font-medium">Discharge H+1</th>
                            <th scope="col" class="px-5 py-3 font-medium">Gelang</th>
                            <th scope="col" class="px-5 py-3 font-medium">Komunikasi PPA</th>
                            <th scope="col" class="px-5 py-3 font-medium">Risiko Jatuh</th>
                            <th scope="col" class="px-5 py-3 font-medium">Skor Akhir</th>
                            <th scope="col" class="px-5 py-3 font-medium">Predikat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($kinerjaList as $kinerja)
                            @php
                                $predicate = match (true) {
                                    (float) $kinerja->skor_akhir >= 91 => 'Sangat Baik',
                                    (float) $kinerja->skor_akhir >= 76 => 'Baik',
                                    (float) $kinerja->skor_akhir >= 61 => 'Cukup',
                                    default => 'Kurang',
                                };
                                $predicateClasses = $predicateStyles[$predicate]['badgeClasses'];
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4 text-stone-600 sm:px-6">{{ $kinerja->tanggal_supervisi?->format('d/m/Y') ?? '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-4 font-medium text-stone-900">{{ $kinerja->ruangan?->nama_ruangan ?? 'Ruangan dihapus' }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-stone-600">{{ $kinerja->supervisor?->name ?? '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-4 tabular-nums text-stone-600">{{ $kinerja->jumlah_pasien }} / {{ $kinerja->tempat_tidur_tersedia }}</td>
                                <td class="whitespace-nowrap px-5 py-4 tabular-nums text-stone-600">{{ $kinerja->jumlah_rekam_medis_24_jam }}</td>
                                <td class="whitespace-nowrap px-5 py-4 tabular-nums text-stone-600">{{ $kinerja->jumlah_asesmen_awal_keperawatan }}</td>
                                <td class="whitespace-nowrap px-5 py-4 tabular-nums text-stone-600">{{ $kinerja->jumlah_kepatuhan_ews }}</td>
                                <td class="whitespace-nowrap px-5 py-4 tabular-nums text-stone-600">{{ $kinerja->jumlah_discharge_planning }}</td>
                                <td class="whitespace-nowrap px-5 py-4 tabular-nums text-stone-600">{{ $kinerja->jumlah_gelang_identitas }}</td>
                                <td class="whitespace-nowrap px-5 py-4 tabular-nums text-stone-600">{{ $kinerja->jumlah_komunikasi_efektif }} / {{ $kinerja->jumlah_komunikasi_ppa_diamati }}</td>
                                <td class="whitespace-nowrap px-5 py-4 tabular-nums text-stone-600">{{ $kinerja->jumlah_asesmen_ulang_resiko_jatuh }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="font-semibold tabular-nums text-stone-800">{{ number_format((float) $kinerja->skor_akhir, 2) }}</span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $predicateClasses }}">{{ $predicate }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($kinerjaList->hasPages())
                <div class="border-t border-stone-200 px-5 py-4 sm:px-6">{{ $kinerjaList->links() }}</div>
            @endif
        @endif
    </section>
</x-component.sidebar>
