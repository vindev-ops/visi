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

class RuanganController extends Controller
{
    public function create(): View
    {
        return view('master_data.ruangan.create');
    }

    public function edit(Ruangan $ruangan): View
    {
        return view('master_data.ruangan.edit', [
            'ruangan' => $ruangan,
        ]);
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');

        $ruanganList = Ruangan::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $searchQuery) use ($search): void {
                    $searchQuery->where('kode_ruangan', 'like', "%{$search}%")
                        ->orWhere('nama_ruangan', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_ruangan')
            ->paginate(8)
            ->withQueryString();

        return view('master_data.ruangan.index', [
            'ruanganList' => $ruanganList,
            'search' => $search,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Ruangan::create($this->validatedData($request));

        return to_route('master-data.ruangan.index')
            ->with('status', 'Data ruangan berhasil ditambahkan.');
    }

    public function update(Request $request, Ruangan $ruangan): RedirectResponse
    {
        $ruangan->update($this->validatedData($request, $ruangan));

        return to_route('master-data.ruangan.index')
            ->with('status', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan): RedirectResponse
    {
        if (
            Tim::query()->where('ruangan_id', $ruangan->id)->exists()
            || Pegawai::query()->where('ruangan_id', $ruangan->id)->exists()
            || $ruangan->kinerjaRuangans()->exists()
        ) {
            return to_route('master-data.ruangan.index')
                ->with('status', 'Ruangan tidak dapat dihapus karena masih digunakan oleh tim, pegawai, atau kinerja ruangan.');
        }

        $ruangan->delete();

        return to_route('master-data.ruangan.index')
            ->with('status', 'Data ruangan berhasil dihapus.');
    }

    /**
     * @return array{kode_ruangan: string, nama_ruangan: string, keterangan: ?string}
     */
    private function validatedData(Request $request, ?Ruangan $ruangan = null): array
    {
        $uniqueCodeRule = Rule::unique('ruangans', 'kode_ruangan');

        if ($ruangan !== null) {
            $uniqueCodeRule->ignore($ruangan);
        }

        return $request->validate([
            'kode_ruangan' => ['required', 'string', 'max:255', $uniqueCodeRule],
            'nama_ruangan' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
