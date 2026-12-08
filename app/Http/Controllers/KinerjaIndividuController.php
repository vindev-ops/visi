<?php

namespace App\Http\Controllers;

use App\Models\KinerjaIndividu;
use App\Models\Pegawai;
use App\Models\Tim;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use LogicException;

class KinerjaIndividuController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'tanggal_dari' => ['nullable', 'date'],
            'tanggal_sampai' => [
                'nullable',
                'date',
                Rule::when($request->filled('tanggal_dari'), ['after_or_equal:tanggal_dari']),
            ],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $tanggalDari = $validated['tanggal_dari'] ?? null;
        $tanggalSampai = $validated['tanggal_sampai'] ?? null;

        $kinerjaList = KinerjaIndividu::query()
            ->with(['pegawai.masterTim', 'pegawai.masterRuangan', 'supervisor'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $searchQuery) use ($search): void {
                    $searchQuery->where('shift_kerja', 'like', "%{$search}%")
                        ->orWhereHas('pegawai', function (Builder $pegawaiQuery) use ($search): void {
                            $pegawaiQuery->where('nama_pegawai', 'like', "%{$search}%")
                                ->orWhereHas('masterRuangan', function (Builder $ruanganQuery) use ($search): void {
                                    $ruanganQuery->where('nama_ruangan', 'like', "%{$search}%");
                                })
                                ->orWhereHas('masterTim', function (Builder $timQuery) use ($search): void {
                                    $timQuery->where('nama_tim', 'like', "%{$search}%");
                                });
                        })
                        ->orWhereHas('supervisor', function (Builder $supervisorQuery) use ($search): void {
                            $supervisorQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($tanggalDari, fn (Builder $query, string $date): Builder => $query->whereDate('tanggal_supervisi', '>=', $date))
            ->when($tanggalSampai, fn (Builder $query, string $date): Builder => $query->whereDate('tanggal_supervisi', '<=', $date))
            ->latest('tanggal_supervisi')
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('kinerja.individu.index', [
            'kinerjaList' => $kinerjaList,
            'search' => $search,
            'tanggalDari' => $tanggalDari,
            'tanggalSampai' => $tanggalSampai,
        ]);
    }

    public function create(): View
    {
        return view('kinerja.individu.create', [
            'timList' => Tim::query()->orderBy('nama_tim')->get(['id', 'nama_tim']),
            'pegawaiList' => Pegawai::query()
                ->orderBy('nama_pegawai')
                ->get(['id', 'nama_pegawai', 'tim_id']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $indicatorTargets = [
            'kebersihan_kerapian' => 10,
            'atribut_seragam' => 5,
            'pelayanan_prima' => 5,
            'kebersihan_tangan' => 5,
            'kepatuhan_apd' => 5,
            'tindakan_sop' => 5,
            'komunikasi_sop' => 5,
        ];

        $yesNoIndicatorFields = ['kebersihan_tangan', 'kepatuhan_apd', 'tindakan_sop', 'komunikasi_sop'];
        $indicatorFields = ['pelayanan_prima'];

        $validated = $request->validate([
            'tim_id' => ['required', 'integer', 'exists:tims,id'],
            'pegawai_id' => [
                'required',
                'integer',
                Rule::exists('pegawais', 'id')->where('tim_id', $request->input('tim_id')),
            ],
            'tanggal_supervisi' => ['required', 'date'],
            'shift_kerja' => ['required', 'string', 'max:50'],
            'jam_kedatangan' => ['required', 'date_format:H:i'],
            'jam_kepulangan' => ['required', 'date_format:H:i'],
            'kebersihan_kerapian' => ['required', 'integer', 'between:1,10'],
            'atribut_seragam' => ['required', 'integer', Rule::in([1, 5])],
            ...array_fill_keys($yesNoIndicatorFields, ['required', 'integer', Rule::in([1, 5])]),
            ...array_fill_keys($indicatorFields, ['required', 'integer', 'between:1,5']),
        ]);

        unset($validated['tim_id']);
        $validated['supervisor_id'] = $request->user()->id;
        $weights = array_fill_keys(array_keys($indicatorTargets), 100 / count($indicatorTargets));
        $validated['skor_akhir'] = $this->calculateWeightedScore($validated, $indicatorTargets, $weights);

        KinerjaIndividu::query()->create($validated);

        return to_route('individu.index')
            ->with('status', 'Penilaian kinerja individu berhasil disimpan.');
    }

    /**
     * @param  array<string, int|float|string>  $valuesByIndicator
     * @param  array<string, int>  $targets
     * @param  array<string, float>  $weights
     */
    private function calculateWeightedScore(array $valuesByIndicator, array $targets, array $weights): float
    {
        if (abs(array_sum($weights) - 100) > 0.0001) {
            throw new LogicException('Total bobot indikator harus 100%.');
        }

        $totalScore = 0;

        foreach ($targets as $indicator => $target) {
            if ($target <= 0) {
                throw new InvalidArgumentException("Target indikator {$indicator} harus lebih besar dari 0.");
            }

            $achievement = min(((float) $valuesByIndicator[$indicator] / $target) * 100, 100);
            $totalScore += round($achievement * ($weights[$indicator] / 100), 2);
        }

        return min(round($totalScore, 2), 100);
    }
}
