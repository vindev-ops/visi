<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Ruangan;
use App\Models\Tim;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    public function create(): View
    {
        $ruanganList = Ruangan::query()
            ->orderBy('nama_ruangan')
            ->get(['id', 'kode_ruangan', 'nama_ruangan']);

        $timList = Tim::query()
            ->with('ruangan:id,nama_ruangan')
            ->orderBy('nama_tim')
            ->get(['id', 'nama_tim', 'ruangan_id']);

        return view('master_data.pegawai.create', [
            'ruanganList' => $ruanganList,
            'timList' => $timList,
        ]);
    }

    public function edit(Pegawai $pegawai): View
    {
        $ruanganList = Ruangan::query()
            ->orderBy('nama_ruangan')
            ->get(['id', 'kode_ruangan', 'nama_ruangan']);

        $timList = Tim::query()
            ->with('ruangan:id,nama_ruangan')
            ->orderBy('nama_tim')
            ->get(['id', 'nama_tim', 'ruangan_id']);

        return view('master_data.pegawai.edit', [
            'pegawai' => $pegawai,
            'ruanganList' => $ruanganList,
            'timList' => $timList,
        ]);
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');

        $pegawaiList = Pegawai::query()
            ->with(['masterRuangan:id,nama_ruangan', 'masterTim:id,nama_tim'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $searchQuery) use ($search): void {
                    $searchQuery->where('nama_pegawai', 'like', "%{$search}%")
                        ->orWhereHas('masterRuangan', function (Builder $ruanganQuery) use ($search): void {
                            $ruanganQuery->where('nama_ruangan', 'like', "%{$search}%");
                        })
                        ->orWhereHas('masterTim', function (Builder $timQuery) use ($search): void {
                            $timQuery->where('nama_tim', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('nama_pegawai')
            ->paginate(6)
            ->withQueryString();

        return view('master_data.pegawai.index', [
            'pegawaiList' => $pegawaiList,
            'search' => $search,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);

        Pegawai::create($validated);

        return to_route('master-data.pegawai.index')
            ->with('status', 'Data pegawai berhasil ditambahkan.');
    }

    public function update(Request $request, Pegawai $pegawai): RedirectResponse
    {
        $pegawai->update($this->validatedData($request));

        return to_route('master-data.pegawai.index')
            ->with('status', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Pegawai $pegawai): RedirectResponse
    {
        if ($pegawai->kinerjaIndividus()->exists()) {
            return to_route('master-data.pegawai.index')
                ->with('status', 'Pegawai tidak dapat dihapus karena masih memiliki data kinerja individu.');
        }

        $pegawai->delete();

        return to_route('master-data.pegawai.index')
            ->with('status', 'Data pegawai berhasil dihapus.');
    }

    /**
     * @return array{nama_pegawai: string, ruangan_id: int, tim_id: int}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_pegawai' => ['required', 'string', 'max:255'],
            'ruangan_id' => ['required', 'integer', 'exists:ruangans,id'],
            'tim_id' => [
                'required',
                'integer',
                Rule::exists('tims', 'id')->where('ruangan_id', $request->input('ruangan_id')),
            ],
        ]);
    }
}
