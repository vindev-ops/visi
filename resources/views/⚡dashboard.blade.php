<x-component.sidebar>
    @php
        $today = now();
        $weekdayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $monthNames = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
        $activeFilterLabels = [];

        if ($selectedMonth !== null) {
            $activeFilterLabels[] = 'Bulan: '.$monthNames[(int) substr($selectedMonth, 5, 2)].' '.substr($selectedMonth, 0, 4);
        } elseif ($selectedYear !== null) {
            $activeFilterLabels[] = 'Tahun: '.$selectedYear;
        }

        if ($selectedYear !== null && $selectedMonth !== null) {
            array_unshift($activeFilterLabels, 'Tahun: '.$selectedYear);
        }

        if ($periodMonths !== null) {
            $activeFilterLabels[] = 'Periode: '.$periodMonths.' bulan terakhir';
        }

        if ($selectedRuanganName !== null) {
            $activeFilterLabels[] = 'Ruangan: '.$selectedRuanganName;
        }

        if ($selectedTimName !== null) {
            $activeFilterLabels[] = 'Tim: '.$selectedTimName;
        }

        $activeFilterCount = count($activeFilterLabels);
        $hasActiveFilters = $activeFilterCount > 0;
    @endphp

    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="mb-2 text-sm font-medium text-emerald-700">Ringkasan Supervisi</p>
            <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Dashboard</h1>
            <p class="mt-1 text-sm text-stone-500">Pantau pelaksanaan supervisi dan tindak lanjut kinerja.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button id="dashboard-filter-toggle" type="button" aria-expanded="{{ $hasActiveFilters ? 'true' : 'false' }}" aria-controls="dashboard-filter-panel" data-dashboard-reveal class="group inline-flex items-center gap-2.5 rounded-xl border border-stone-200 bg-white px-4 py-3.5 text-sm font-semibold text-stone-700 shadow-sm transition duration-200 hover:border-emerald-300 hover:bg-emerald-50/60 hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 {{ $hasActiveFilters ? 'is-open border-emerald-200 bg-emerald-50/40 text-emerald-800' : '' }}">
                <svg id="dashboard-filter-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5 transition-transform duration-300 ease-out" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 12h10m-7 6h4" />
                    <circle cx="8" cy="6" r="1.5" fill="currentColor" stroke="none" />
                    <circle cx="15" cy="12" r="1.5" fill="currentColor" stroke="none" />
                    <circle cx="11" cy="18" r="1.5" fill="currentColor" stroke="none" />
                </svg>
                <span>Filter</span>
                @if ($hasActiveFilters)
                    <span class="grid size-5 place-items-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-800">{{ $activeFilterCount }}</span>
                @endif
            </button>
            <time datetime="{{ $today->toDateString() }}" data-dashboard-reveal class="inline-flex w-fit items-center gap-3 rounded-xl border border-emerald-100 bg-linear-to-br from-emerald-50 to-white px-4 py-3 shadow-sm">
                <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-white text-emerald-700 shadow-sm" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v3m9-3v3m-12 3h15m-15-4.5h15A1.5 1.5 0 0 1 21 6.75v12A1.5 1.5 0 0 1 19.5 20.25h-15A1.5 1.5 0 0 1 3 18.75v-12a1.5 1.5 0 0 1 1.5-1.5Z" />
                    </svg>
                </span>
                <span class="flex flex-col">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-emerald-700">Hari ini</span>
                    <span class="mt-0.5 text-sm font-semibold text-stone-800">{{ $weekdayNames[$today->dayOfWeekIso] }}, {{ $today->format('d') }} {{ $monthNames[$today->month] }} {{ $today->format('Y') }}</span>
                </span>
            </time>
        </div>
    </div>

    @if ($hasActiveFilters)
        <div class="mb-4 flex flex-wrap items-center gap-2" aria-label="Filter yang sedang aktif">
            @foreach ($activeFilterLabels as $filterLabel)
                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-800">{{ $filterLabel }}</span>
            @endforeach
        </div>
    @endif

    <div id="dashboard-filter-panel" class="dashboard-filter-panel {{ $hasActiveFilters ? 'is-open' : '' }}" aria-hidden="{{ $hasActiveFilters ? 'false' : 'true' }}" @unless ($hasActiveFilters) inert @endunless>
        <div class="dashboard-filter-panel-inner">
            <form method="GET" action="{{ route('dashboard') }}" class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm sm:p-5" aria-label="Filter dashboard">
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5 lg:gap-4">
                    <label for="tahun" class="flex flex-col gap-1.5 text-sm text-stone-600">
                        Tahun
                        <select id="tahun" name="tahun" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-800 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                            <option value="">Semua tahun</option>
                            @foreach ($yearOptions as $year)
                                <option value="{{ $year }}" @selected($selectedYear === $year)>{{ $year }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label for="bulan" class="flex flex-col gap-1.5 text-sm text-stone-600">
                        Bulan
                        <select id="bulan" name="bulan" data-default-year="{{ now()->year }}" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-800 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                            <option value="">Semua bulan</option>
                            @foreach ($monthOptions as $month => $label)
                                <option value="{{ $month }}" @selected($selectedMonth === $month)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label for="periode" class="flex flex-col gap-1.5 text-sm text-stone-600">
                        Periode
                        <select id="periode" name="periode" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-800 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                            <option value="">Semua periode</option>
                            @foreach ([3 => '3 bulan terakhir', 6 => '6 bulan terakhir', 12 => '12 bulan terakhir'] as $months => $label)
                                <option value="{{ $months }}" @selected($periodMonths === $months)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label for="ruangan_id" class="flex flex-col gap-1.5 text-sm text-stone-600">
                        Ruangan
                        <select id="ruangan_id" name="ruangan_id" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-800 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                            <option value="">Semua ruangan</option>
                            @foreach ($ruanganList as $ruangan)
                                <option value="{{ $ruangan->id }}" @selected((string) $selectedRuanganId === (string) $ruangan->id)>{{ $ruangan->nama_ruangan }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label for="tim_id" class="flex flex-col gap-1.5 text-sm text-stone-600 sm:col-span-2 lg:col-span-1">
                        Tim
                        <select id="tim_id" name="tim_id" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-800 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                            <option value="">Semua tim</option>
                            @foreach ($timList as $tim)
                                <option value="{{ $tim->id }}" data-ruangan-id="{{ $tim->ruangan_id }}" @selected((string) $selectedTimId === (string) $tim->id)>{{ $tim->nama_tim }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="mt-4 flex flex-col gap-3 border-t border-stone-100 pt-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-stone-500">Pilih Tahun/Bulan atau Periode terakhir. Memilih salah satunya akan menyesuaikan opsi waktu lainnya secara otomatis.</p>
                    <div class="flex shrink-0 gap-2">
                        @if ($hasActiveFilters)
                            <a href="{{ route('dashboard') }}" class="inline-flex flex-1 justify-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 transition hover:bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 sm:flex-none">Reset</a>
                        @endif
                        <button type="submit" class="inline-flex flex-1 justify-center rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 sm:flex-none">Terapkan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <section class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan supervisi">
        @foreach ($summaryCards as $card)
            <article wire:key="summary-card-{{ Str::slug($card['label']) }}" data-dashboard-reveal class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-stone-500">{{ $card['label'] }}</p>
                        <p class="mt-3 text-4xl font-bold tracking-tight text-stone-900">
                            @if ($card['countTarget'] !== null)
                                <span data-dashboard-count="{{ $card['countTarget'] }}" data-decimals="{{ $card['countDecimals'] }}">{{ $card['value'] }}</span>
                            @else
                                {{ $card['value'] }}
                            @endif
                        </p>
                        <p class="mt-2 text-sm text-stone-500">{{ $card['description'] }}</p>
                    </div>
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-emerald-50 text-lg font-semibold text-emerald-700" aria-hidden="true">
                        @if ($card['icon'] === 'pegawai')
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd" />
                            </svg>
                        @elseif ($card['icon'] === 'supervisi')
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                            <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.116-.062l3-3.75Z" clip-rule="evenodd" />
                            </svg>
                        @elseif ($card['icon'] === 'penilaian')
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75ZM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 0 1-1.875-1.875V8.625ZM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 0 1 3 19.875v-6.75Z" />
                            </svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003ZM12 8.25a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Zm0 8.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </span>
                </div>
            </article>
        @endforeach
    </section>

    @php
        $chartLeft = 48;
        $chartRight = 740;
        $chartTop = 34;
        $chartBottom = 220;
        $chartStep = ($chartRight - $chartLeft) / max(1, count($performanceTrend) - 1);
        $chartBarWidth = min(30, $chartStep * 0.34);
        $showChartValues = count($performanceTrend) <= 12;
    @endphp

    <section class="mb-6 grid gap-6 xl:grid-cols-[1.5fr_1fr]" aria-label="Grafik kinerja individu">
        <article data-dashboard-reveal class="min-w-0 rounded-xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-stone-900">Tren Skor Kinerja Individu</h2>
                    <p class="mt-1 text-sm text-stone-500">Rata-rata skor akhir pada {{ $rangeLabel }}.</p>
                </div>
                <span class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700">
                    <span class="size-2.5 rounded-full bg-emerald-500"></span> Rata-rata skor (0–100)
                </span>
            </div>

            <p class="mb-2 text-xs text-stone-500 sm:hidden">Geser grafik ke samping untuk melihat semua bulan.</p>
            <div id="dashboard-chart-wrapper" class="relative">
                <div id="dashboard-chart-scroll" class="-mx-5 overflow-x-auto overscroll-x-contain px-5 sm:mx-0 sm:px-0" role="region" aria-label="Grafik tren, dapat digeser ke samping" tabindex="0">
                    <svg viewBox="0 0 760 275" class="block min-w-140 w-full md:min-w-0" role="img" aria-label="Grafik kolom rata-rata skor kinerja individu pada {{ $rangeLabel }}">
                        @foreach ([0, 25, 50, 75, 100] as $scale)
                            @php
                                $y = $chartBottom - (($scale / 100) * ($chartBottom - $chartTop));
                            @endphp
                            <line x1="{{ $chartLeft }}" y1="{{ $y }}" x2="{{ $chartRight }}" y2="{{ $y }}" stroke="#e7e5e4" stroke-dasharray="4 5" />
                            <text x="{{ $chartLeft - 18 }}" y="{{ $y + 4 }}" text-anchor="end" fill="#78716c" font-size="11">{{ $scale }}</text>
                        @endforeach

                        @foreach ($performanceTrend as $index => $point)
                            @php
                                $x = $chartLeft + ($index * $chartStep);
                                $barHeight = $point['average'] === null ? 0 : ($point['average'] / 100) * ($chartBottom - $chartTop);
                            @endphp
                            @if ($point['average'] !== null)
                                <rect
                                    data-dashboard-chart-bar
                                    data-chart-label="{{ $point['label'] }}"
                                    data-chart-average="{{ number_format($point['average'], 2, ',', '.') }}"
                                    data-chart-count="{{ $point['count'] }}"
                                    tabindex="0"
                                    role="graphics-symbol"
                                    aria-label="{{ $point['label'] }}: rata-rata {{ number_format($point['average'], 2, ',', '.') }} dari 100, {{ $point['count'] }} penilaian"
                                    x="{{ $x - ($chartBarWidth / 2) }}"
                                    y="{{ $chartBottom - $barHeight }}"
                                    width="{{ $chartBarWidth }}"
                                    height="{{ $barHeight }}"
                                    rx="6"
                                    fill="#059669"
                                    class="cursor-pointer transition-colors duration-150 focus:outline-none"
                                />
                                @if ($showChartValues)
                                    <text x="{{ $x }}" y="{{ max(16, $chartBottom - $barHeight - 8) }}" text-anchor="middle" fill="#047857" font-size="11" font-weight="600" class="pointer-events-none">{{ number_format($point['average'], 1, ',', '.') }}</text>
                                @endif
                            @endif
                            <text x="{{ $x }}" y="258" text-anchor="middle" fill="#78716c" font-size="12">{{ $point['label'] }}</text>
                        @endforeach
                    </svg>
                </div>

                <div
                    id="dashboard-chart-tooltip"
                    role="status"
                    aria-live="polite"
                    class="pointer-events-none absolute left-0 top-0 z-20 hidden w-max max-w-56 -translate-x-1/2 -translate-y-full rounded-xl border border-stone-700/80 bg-stone-900 px-3.5 py-2.5 text-xs text-white shadow-lg shadow-stone-900/20"
                >
                    <p id="dashboard-chart-tooltip-label" class="font-semibold text-emerald-300"></p>
                    <div class="mt-1 space-y-0.5 tabular-nums">
                        <p class="flex items-center justify-between gap-4 text-stone-200">
                            <span>Rata-rata</span>
                            <span id="dashboard-chart-tooltip-average" class="font-semibold text-white"></span>
                        </p>
                        <p class="flex items-center justify-between gap-4 text-stone-200">
                            <span>Jumlah penilaian</span>
                            <span id="dashboard-chart-tooltip-count" class="font-semibold text-white"></span>
                        </p>
                    </div>
                </div>
            </div>

            @if (collect($performanceTrend)->sum('count') === 0)
                <p class="mt-2 rounded-lg bg-stone-50 px-4 py-3 text-center text-sm text-stone-500">Belum ada data penilaian dalam rentang yang dipilih.</p>
            @else
                <div class="mt-2 flex flex-wrap gap-x-5 gap-y-2 text-xs text-stone-500">
                    @foreach ($performanceTrend as $point)
                        <span>{{ $point['label'] }}: {{ $point['count'] }} penilaian</span>
                    @endforeach
                </div>
            @endif
        </article>

        <article data-dashboard-reveal class="min-w-0 rounded-xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-stone-900">Distribusi Predikat</h2>
                <p class="mt-1 text-sm text-stone-500">Jumlah penilaian menurut predikat kinerja.</p>
            </div>

            @if ($assessmentCount === 0)
                <div class="flex min-h-52 items-center justify-center rounded-lg border border-dashed border-stone-300 bg-stone-50 px-5 text-center">
                    <p class="text-sm text-stone-500">Grafik predikat akan tampil setelah penilaian tersimpan.</p>
                </div>
            @else
                <div class="space-y-5" role="img" aria-label="Grafik batang distribusi predikat dari {{ $assessmentCount }} penilaian">
                    @foreach ($predicateDistribution as $predicate)
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                                <span class="font-medium text-stone-700">{{ $predicate['label'] }}</span>
                                <span class="tabular-nums text-stone-500">{{ $predicate['count'] }} <span class="text-xs">({{ number_format($predicate['percentage'], 1, ',', '.') }}%)</span></span>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-stone-100">
                                <div data-dashboard-progress-bar class="h-full rounded-full {{ $predicate['color'] }}" @style(['width: ' . $predicate['percentage'] . '%'])></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="mt-8 border-t border-stone-100 pt-4 text-xs text-stone-500">Total {{ $assessmentCount }} penilaian kinerja individu.</p>
            @endif
        </article>
    </section>

    <style>
        .dashboard-filter-panel {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            transform: translateY(-8px);
            transition: grid-template-rows 320ms cubic-bezier(0.2, 0.7, 0.2, 1), opacity 220ms ease, transform 320ms cubic-bezier(0.2, 0.7, 0.2, 1), margin-bottom 320ms cubic-bezier(0.2, 0.7, 0.2, 1);
        }

        .dashboard-filter-panel.is-open {
            grid-template-rows: 1fr;
            margin-bottom: 1.5rem;
            opacity: 1;
            transform: translateY(0);
        }

        .dashboard-filter-panel-inner {
            min-height: 0;
            overflow: hidden;
        }

        #dashboard-filter-toggle.is-open #dashboard-filter-icon {
            transform: rotate(90deg) scale(1.08);
        }

        [data-dashboard-chart-bar]:hover,
        [data-dashboard-chart-bar]:focus-visible {
            fill: #047857;
        }

        @media (prefers-reduced-motion: reduce) {
            .dashboard-filter-panel,
            #dashboard-filter-icon {
                transition: none;
            }
        }

        @media (prefers-reduced-motion: no-preference) {
            html.dashboard-animations-enabled [data-dashboard-reveal] {
                opacity: 0;
                transform: translateY(16px);
                transition: opacity 550ms ease, transform 550ms cubic-bezier(0.2, 0.7, 0.2, 1);
            }

            html.dashboard-animations-enabled [data-dashboard-reveal].dashboard-visible {
                opacity: 1;
                transform: translateY(0);
            }

            html.dashboard-animations-enabled [data-dashboard-chart-bar] {
                transform: scaleY(0);
                transform-box: fill-box;
                transform-origin: bottom;
                transition: transform 850ms cubic-bezier(0.2, 0.7, 0.2, 1);
            }

            html.dashboard-animations-enabled .dashboard-visible [data-dashboard-chart-bar] {
                transform: scaleY(1);
            }

            html.dashboard-animations-enabled [data-dashboard-progress-bar] {
                transform: scaleX(0);
                transform-origin: left;
                transition: transform 850ms cubic-bezier(0.2, 0.7, 0.2, 1);
            }

            html.dashboard-animations-enabled .dashboard-visible [data-dashboard-progress-bar] {
                transform: scaleX(1);
            }
        }
    </style>

    <script>
        (() => {
            const filterToggle = document.getElementById('dashboard-filter-toggle');
            const filterPanel = document.getElementById('dashboard-filter-panel');
            const tahunSelect = document.getElementById('tahun');
            const bulanSelect = document.getElementById('bulan');
            const periodeSelect = document.getElementById('periode');
            const ruanganSelect = document.getElementById('ruangan_id');
            const timSelect = document.getElementById('tim_id');

            filterToggle?.addEventListener('click', () => {
                const isOpen = filterToggle.getAttribute('aria-expanded') === 'true';

                filterToggle.setAttribute('aria-expanded', String(!isOpen));
                filterToggle.classList.toggle('is-open', !isOpen);
                filterPanel?.classList.toggle('is-open', !isOpen);
                filterPanel?.setAttribute('aria-hidden', String(isOpen));

                if (filterPanel) {
                    filterPanel.inert = isOpen;
                }
            });

            const syncMonthOptionYear = (targetYear) => {
                if (!bulanSelect) {
                    return;
                }

                const resolvedYear = targetYear || bulanSelect.dataset.defaultYear;
                const currentMonthValue = bulanSelect.value;

                Array.from(bulanSelect.options).forEach((option) => {
                    if (!option.value) {
                        return;
                    }

                    const monthSuffix = option.value.slice(5);
                    option.value = `${resolvedYear}-${monthSuffix}`;
                });

                if (currentMonthValue) {
                    bulanSelect.value = `${resolvedYear}-${currentMonthValue.slice(5)}`;
                }
            };

            tahunSelect?.addEventListener('change', () => {
                syncMonthOptionYear(tahunSelect.value);

                if (tahunSelect.value && periodeSelect) {
                    periodeSelect.value = '';
                }
            });

            bulanSelect?.addEventListener('change', () => {
                if (bulanSelect.value && periodeSelect) {
                    periodeSelect.value = '';
                }
            });

            periodeSelect?.addEventListener('change', () => {
                if (periodeSelect.value) {
                    if (tahunSelect) {
                        tahunSelect.value = '';
                    }

                    if (bulanSelect) {
                        bulanSelect.value = '';
                        syncMonthOptionYear('');
                    }
                }
            });

            const filterTimByRuangan = () => {
                if (!ruanganSelect || !timSelect) {
                    return;
                }

                const selectedRuanganId = ruanganSelect.value;

                Array.from(timSelect.options).forEach((option) => {
                    if (!option.dataset.ruanganId) {
                        return;
                    }

                    const matchesRuangan = !selectedRuanganId || option.dataset.ruanganId === selectedRuanganId;
                    option.hidden = !matchesRuangan;
                    option.disabled = !matchesRuangan;
                });

                if (timSelect.selectedOptions[0]?.disabled) {
                    timSelect.value = '';
                }
            };

            ruanganSelect?.addEventListener('change', filterTimByRuangan);
            filterTimByRuangan();

            const chartWrapper = document.getElementById('dashboard-chart-wrapper');
            const chartScroll = document.getElementById('dashboard-chart-scroll');
            const chartTooltip = document.getElementById('dashboard-chart-tooltip');
            const chartTooltipLabel = document.getElementById('dashboard-chart-tooltip-label');
            const chartTooltipAverage = document.getElementById('dashboard-chart-tooltip-average');
            const chartTooltipCount = document.getElementById('dashboard-chart-tooltip-count');
            const chartBars = document.querySelectorAll('[data-dashboard-chart-bar]');

            const hideChartTooltip = () => {
                chartTooltip?.classList.add('hidden');
            };

            const showChartTooltip = (bar) => {
                if (!chartWrapper || !chartTooltip || !chartTooltipLabel || !chartTooltipAverage || !chartTooltipCount) {
                    return;
                }

                chartTooltipLabel.textContent = bar.dataset.chartLabel ?? '';
                chartTooltipAverage.textContent = `${bar.dataset.chartAverage ?? '0,00'} / 100`;
                chartTooltipCount.textContent = `${bar.dataset.chartCount ?? '0'} penilaian`;
                chartTooltip.classList.remove('hidden');

                const wrapperRect = chartWrapper.getBoundingClientRect();
                const barRect = bar.getBoundingClientRect();
                const tooltipWidth = chartTooltip.offsetWidth;
                const tooltipHeight = chartTooltip.offsetHeight;

                const rawLeft = barRect.left - wrapperRect.left + (barRect.width / 2);
                const minLeft = (tooltipWidth / 2) + 8;
                const maxLeft = Math.max(minLeft, wrapperRect.width - (tooltipWidth / 2) - 8);
                const clampedLeft = Math.min(Math.max(rawLeft, minLeft), maxLeft);
                const top = Math.max(tooltipHeight + 8, barRect.top - wrapperRect.top - 10);

                chartTooltip.style.left = `${clampedLeft}px`;
                chartTooltip.style.top = `${top}px`;
            };

            chartBars.forEach((bar) => {
                bar.addEventListener('mouseenter', () => showChartTooltip(bar));
                bar.addEventListener('focus', () => showChartTooltip(bar));
                bar.addEventListener('click', (event) => {
                    event.stopPropagation();
                    showChartTooltip(bar);
                });
                bar.addEventListener('mouseleave', hideChartTooltip);
                bar.addEventListener('blur', hideChartTooltip);
            });

            chartScroll?.addEventListener('scroll', hideChartTooltip, { passive: true });
            document.addEventListener('click', (event) => {
                if (!event.target.closest('[data-dashboard-chart-bar]')) {
                    hideChartTooltip();
                }
            });

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            document.documentElement.classList.add('dashboard-animations-enabled');

            const revealElements = document.querySelectorAll('[data-dashboard-reveal]');

            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('dashboard-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });

                revealElements.forEach((element, index) => {
                    element.style.transitionDelay = `${Math.min(index * 70, 350)}ms`;
                    revealObserver.observe(element);
                });
            } else {
                revealElements.forEach((element) => element.classList.add('dashboard-visible'));
            }

            const numberFormatter = (decimals) => new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals,
            });

            const animateCount = (element) => {
                const target = Number(element.dataset.dashboardCount);
                const decimals = Number(element.dataset.decimals ?? 0);
                const formatter = numberFormatter(decimals);
                const duration = 1100;
                let startedAt;

                const updateCount = (timestamp) => {
                    startedAt ??= timestamp;
                    const progress = Math.min((timestamp - startedAt) / duration, 1);
                    const easedProgress = 1 - Math.pow(1 - progress, 3);

                    element.textContent = formatter.format(target * easedProgress);

                    if (progress < 1) {
                        window.requestAnimationFrame(updateCount);
                    }
                };

                window.requestAnimationFrame(updateCount);
            };

            const countElements = document.querySelectorAll('[data-dashboard-count]');

            if ('IntersectionObserver' in window) {
                const countObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            animateCount(entry.target);
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.5 });

                countElements.forEach((element) => countObserver.observe(element));
            } else {
                countElements.forEach(animateCount);
            }
        })();

        const currentDate = new Date();
        const nextMonthStartsAt = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 1).getTime();

        const refreshDashboardAtMonthChange = () => {
            const millisecondsUntilNextMonth = nextMonthStartsAt - Date.now();

            if (millisecondsUntilNextMonth <= 0) {
                window.location.reload();

                return;
            }

            window.setTimeout(refreshDashboardAtMonthChange, Math.min(millisecondsUntilNextMonth, 60 * 60 * 1000));
        };

        refreshDashboardAtMonthChange();
    </script>
</x-component.sidebar>
