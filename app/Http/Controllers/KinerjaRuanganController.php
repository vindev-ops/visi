<?php

namespace App\Http\Controllers;

use App\Models\KinerjaRuangan;
use App\Models\Ruangan;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KinerjaRuanganController extends Controller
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

        $kinerjaList = KinerjaRuangan::query()
            ->with(['ruangan:id,kode_ruangan,nama_ruangan', 'supervisor:id,name'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $searchQuery) use ($search): void {
                    $searchQuery->whereHas('ruangan', function (Builder $ruanganQuery) use ($search): void {
                        $ruanganQuery->where('nama_ruangan', 'like', "%{$search}%")
                            ->orWhere('kode_ruangan', 'like', "%{$search}%");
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

        return view('kinerja.ruangan.index', [
            'kinerjaList' => $kinerjaList,
            'search' => $search,
            'tanggalDari' => $tanggalDari,
            'tanggalSampai' => $tanggalSampai,
        ]);
    }

    public function create(): View
    {
        return view('kinerja.ruangan.create', [
            'ruanganList' => Ruangan::query()
                ->orderBy('nama_ruangan')
                ->get(['id', 'kode_ruangan', 'nama_ruangan']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ruangan_id' => ['required', 'integer', 'exists:ruangans,id'],
            'tanggal_supervisi' => ['required', 'date'],
            'jumlah_pasien' => ['required', 'integer', 'min:0'],
            'tempat_tidur_tersedia' => ['required', 'integer', 'min:0'],
            'jumlah_rekam_medis_24_jam' => ['required', 'integer', 'min:0'],
            'jumlah_asesmen_awal_keperawatan' => ['required', 'integer', 'min:0'],
            'jumlah_kepatuhan_ews' => ['required', 'integer', 'min:0'],
            'jumlah_discharge_planning' => ['required', 'integer', 'min:0'],
            'jumlah_gelang_identitas' => ['required', 'integer', 'min:0'],
            'jumlah_komunikasi_ppa_diamati' => ['required', 'integer', 'min:0'],
            'jumlah_komunikasi_efektif' => ['required', 'integer', 'min:0', 'lte:jumlah_komunikasi_ppa_diamati'],
            'jumlah_asesmen_ulang_resiko_jatuh' => ['required', 'integer', 'min:0'],
        ]);

        $validated['supervisor_id'] = $request->user()->id;
        $validated['skor_akhir'] = $this->calculateScore($validated);

        KinerjaRuangan::query()->create($validated);

        return to_route('ruangan.index')
            ->with('status', 'Penilaian kinerja ruangan berhasil disimpan.');
    }

    /**
     * @param  array<string, int|string>  $data
     */
    private function calculateScore(array $data): float
    {
        $patientIndicators = [
            'jumlah_rekam_medis_24_jam',
            'jumlah_asesmen_awal_keperawatan',
            'jumlah_kepatuhan_ews',
            'jumlah_discharge_planning',
            'jumlah_gelang_identitas',
            'jumlah_asesmen_ulang_resiko_jatuh',
        ];

        $indicatorScores = [];
        $patientCount = (int) $data['jumlah_pasien'];

        if ($patientCount > 0) {
            foreach ($patientIndicators as $field) {
                $indicatorScores[] = min(((float) $data[$field] / $patientCount) * 100, 100);
            }
        }

        $observedPpaCount = (int) $data['jumlah_komunikasi_ppa_diamati'];

        if ($observedPpaCount > 0) {
            $indicatorScores[] = min(((float) $data['jumlah_komunikasi_efektif'] / $observedPpaCount) * 100, 100);
        }

        if ($indicatorScores === []) {
            return 0.0;
        }

        return min(round(array_sum($indicatorScores) / count($indicatorScores), 2), 100);
    }
}
