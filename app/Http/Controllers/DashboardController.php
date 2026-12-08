<?php

namespace App\Http\Controllers;

use App\Models\KinerjaIndividu;
use App\Models\Pegawai;
use App\Models\Ruangan;
use App\Models\Tim;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $minimumAssessmentDate = KinerjaIndividu::query()->min('tanggal_supervisi');
        $firstAssessmentYear = $minimumAssessmentDate === null
            ? now()->year
            : min((int) substr($minimumAssessmentDate, 0, 4), now()->year);
        $yearOptions = array_reverse(range($firstAssessmentYear, now()->year));
        $filters = $request->validate([
            'tahun' => ['nullable', 'integer', Rule::in($yearOptions)],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'periode' => ['nullable', 'integer', Rule::in([3, 6, 12])],
            'ruangan_id' => ['nullable', 'integer', 'exists:ruangans,id'],
            'tim_id' => ['nullable', 'integer', 'exists:tims,id'],
        ]);

        $selectedYear = isset($filters['tahun']) ? (int) $filters['tahun'] : null;
        $selectedMonth = isset($filters['bulan']) ? $filters['bulan'] : null;
        if ($selectedYear !== null && $selectedMonth !== null) {
            $selectedMonth = sprintf('%04d-%s', $selectedYear, substr($selectedMonth, 5, 2));
        }
        $periodMonths = ($selectedYear !== null || $selectedMonth !== null)
            ? null
            : (isset($filters['periode']) ? (int) $filters['periode'] : null);
        $selectedRuanganId = isset($filters['ruangan_id']) ? (int) $filters['ruangan_id'] : null;
        $selectedTimId = isset($filters['tim_id']) ? (int) $filters['tim_id'] : null;
        $monthOptionsYear = $selectedYear ?? ($selectedMonth === null ? now()->year : (int) substr($selectedMonth, 0, 4));
        $monthOptions = collect(range(1, 12))
            ->mapWithKeys(fn (int $month): array => [
                sprintf('%04d-%02d', $monthOptionsYear, $month) => $monthNames[$month],
            ]);
        $ruanganList = Ruangan::query()->orderBy('nama_ruangan')->get(['id', 'nama_ruangan']);
        $timList = Tim::query()->orderBy('nama_tim')->get(['id', 'nama_tim', 'ruangan_id']);
        if ($selectedRuanganId !== null && $selectedTimId !== null) {
            $selectedTim = $timList->firstWhere('id', $selectedTimId);
            if ($selectedTim !== null && (int) $selectedTim->ruangan_id !== $selectedRuanganId) {
                $selectedTimId = null;
            }
        }
        $selectedRuanganName = $ruanganList->firstWhere('id', $selectedRuanganId)?->nama_ruangan;
        $selectedTimName = $timList->firstWhere('id', $selectedTimId)?->nama_tim;
        $pegawaiCount = Pegawai::query()
            ->when($selectedRuanganId, fn (Builder $query): Builder => $query->where('ruangan_id', $selectedRuanganId))
            ->when($selectedTimId, fn (Builder $query): Builder => $query->where('tim_id', $selectedTimId))
            ->count();

        $assessmentQuery = KinerjaIndividu::query()
            ->when($selectedRuanganId || $selectedTimId, function (Builder $query) use ($selectedRuanganId, $selectedTimId): void {
                $query->whereHas('pegawai', function (Builder $pegawaiQuery) use ($selectedRuanganId, $selectedTimId): void {
                    $pegawaiQuery
                        ->when($selectedRuanganId, fn (Builder $q): Builder => $q->where('ruangan_id', $selectedRuanganId))
                        ->when($selectedTimId, fn (Builder $q): Builder => $q->where('tim_id', $selectedTimId));
                });
            });

        if ($selectedMonth !== null) {
            $monthDate = now()->createFromFormat('Y-m-d', $selectedMonth.'-01');
            $rangeStart = $monthDate->copy()->startOfMonth();
            $rangeEnd = $monthDate->copy()->endOfMonth();
        } elseif ($selectedYear !== null) {
            $rangeStart = now()->setDate($selectedYear, 1, 1)->startOfDay();
            $rangeEnd = now()->setDate($selectedYear, 12, 31)->endOfDay();
        } elseif ($periodMonths !== null) {
            $rangeEnd = now()->endOfDay();
            $rangeStart = now()->startOfMonth()->subMonths($periodMonths - 1)->startOfDay();
        } else {
            $rangeStart = null;
            $rangeEnd = null;
        }

        if ($rangeStart !== null && $rangeEnd !== null) {
            $assessmentQuery
                ->whereDate('tanggal_supervisi', '>=', $rangeStart->toDateString())
                ->whereDate('tanggal_supervisi', '<=', min($rangeEnd, now())->toDateString());
        }

        $assessments = (clone $assessmentQuery)
            ->whereNotNull('skor_akhir')
            ->get(['tanggal_supervisi', 'skor_akhir']);
        $supervisionCount = (clone $assessmentQuery)->count();
        $averageScore = (clone $assessmentQuery)->whereNotNull('skor_akhir')->avg('skor_akhir');
        $followUpCount = (clone $assessmentQuery)
            ->whereNotNull('skor_akhir')
            ->where('skor_akhir', '<=', 60)
            ->count();

        $trendDates = $assessments
            ->map(fn ($assessment): Carbon => Carbon::parse($assessment->tanggal_supervisi))
            ->filter();
        $trendStart = $rangeStart ?? ($trendDates->isEmpty()
            ? null
            : $trendDates->min()->copy()->startOfMonth());
        $trendEnd = $rangeEnd === null
            ? ($trendDates->isEmpty()
                ? now()->startOfMonth()
                : $trendDates->max()->copy()->startOfMonth())
            : min($rangeEnd, now())->startOfMonth();
        $trendStart ??= $trendEnd->copy();
        $trendMonths = max(1, $trendStart->diffInMonths($trendEnd) + 1);
        $trendRecords = $assessments->groupBy(fn ($assessment): string => $assessment->tanggal_supervisi->format('Y-m'));
        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $performanceTrend = collect(range(0, $trendMonths - 1))
            ->map(function (int $monthOffset) use ($trendStart, $trendRecords, $monthLabels): array {
                $month = $trendStart->copy()->addMonths($monthOffset);
                $monthlyAssessments = $trendRecords->get($month->format('Y-m'), collect());

                return [
                    'label' => $monthLabels[$month->month - 1].' '.$month->format('y'),
                    'average' => $monthlyAssessments->isEmpty()
                        ? null
                        : round((float) $monthlyAssessments->avg(fn ($assessment): float => (float) $assessment->skor_akhir), 2),
                    'count' => $monthlyAssessments->count(),
                ];
            })
            ->all();

        $predicateDistribution = collect([
            ['label' => 'Sangat Baik', 'count' => $assessments->where('skor_akhir', '>=', 91)->count(), 'color' => 'bg-emerald-500'],
            ['label' => 'Baik', 'count' => $assessments->where('skor_akhir', '>=', 76)->where('skor_akhir', '<', 91)->count(), 'color' => 'bg-sky-500'],
            ['label' => 'Cukup', 'count' => $assessments->where('skor_akhir', '>=', 61)->where('skor_akhir', '<', 76)->count(), 'color' => 'bg-amber-500'],
            ['label' => 'Kurang', 'count' => $assessments->where('skor_akhir', '<=', 60)->count(), 'color' => 'bg-rose-500'],
        ]);
        $assessmentCount = $predicateDistribution->sum('count');
        $predicateDistribution = $predicateDistribution
            ->map(fn (array $predicate): array => [
                ...$predicate,
                'percentage' => $assessmentCount === 0 ? 0 : round(($predicate['count'] / $assessmentCount) * 100, 2),
            ])
            ->all();
        $rangeLabel = $selectedMonth !== null
            ? $monthNames[(int) substr($selectedMonth, 5, 2)].' '.substr($selectedMonth, 0, 4)
            : ($selectedYear !== null ? (string) $selectedYear : ($periodMonths !== null ? $periodMonths.' bulan terakhir' : 'Semua data'));

        $pegawaiDescription = match (true) {
            $selectedTimName !== null && $selectedRuanganName !== null => 'Pegawai terdaftar pada tim '.$selectedTimName.' ('.$selectedRuanganName.')',
            $selectedTimName !== null => 'Pegawai terdaftar pada tim '.$selectedTimName,
            $selectedRuanganName !== null => 'Pegawai terdaftar pada ruangan '.$selectedRuanganName,
            default => 'Pegawai terdaftar dari seluruh tim',
        };

        return view('⚡dashboard', [
            'summaryCards' => [
                [
                    'label' => 'Pegawai Terdaftar',
                    'value' => $pegawaiCount,
                    'countTarget' => $pegawaiCount,
                    'countDecimals' => 0,
                    'description' => $pegawaiDescription,
                    'icon' => 'pegawai',
                ],
                ['label' => 'Total Supervisi', 'value' => $supervisionCount, 'countTarget' => $supervisionCount, 'countDecimals' => 0, 'description' => 'Penilaian pada '.$rangeLabel, 'icon' => 'supervisi'],
                [
                    'label' => 'Rata-rata Penilaian',
                    'value' => $averageScore === null ? '—' : number_format((float) $averageScore, 2, ',', '.'),
                    'countTarget' => $averageScore === null ? null : (float) $averageScore,
                    'countDecimals' => 2,
                    'description' => 'Skor rata-rata pada '.$rangeLabel.' (0–100)',
                    'icon' => 'penilaian',
                ],
                ['label' => 'Perlu Tindak Lanjut', 'value' => $followUpCount, 'countTarget' => $followUpCount, 'countDecimals' => 0, 'description' => 'Penilaian dengan skor maksimal 60 pada '.$rangeLabel, 'icon' => 'tindak_lanjut'],
            ],
            'performanceTrend' => $performanceTrend,
            'predicateDistribution' => $predicateDistribution,
            'assessmentCount' => $assessmentCount,
            'ruanganList' => $ruanganList,
            'selectedRuanganId' => $selectedRuanganId,
            'selectedRuanganName' => $selectedRuanganName,
            'timList' => $timList,
            'selectedTimId' => $selectedTimId,
            'selectedTimName' => $selectedTimName,
            'periodMonths' => $periodMonths,
            'monthOptions' => $monthOptions,
            'selectedMonth' => $selectedMonth,
            'yearOptions' => $yearOptions,
            'selectedYear' => $selectedYear,
            'rangeLabel' => $rangeLabel,
        ]);
    }
}
