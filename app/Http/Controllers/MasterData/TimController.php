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
use Illuminate\Support\Facades\DB;

class TimController extends Controller
{
    public function create(): View
    {
        $ruanganList = Ruangan::query()
            ->orderBy('nama_ruangan')
            ->get(['id', 'kode_ruangan', 'nama_ruangan']);

        return view('master_data.tim.create', [
            'ruanganList' => $ruanganList,
        ]);
    }

    public function edit(Tim $tim): View
    {
        $ruanganList = Ruangan::query()
            ->orderBy('nama_ruangan')
            ->get(['id', 'kode_ruangan', 'nama_ruangan']);

        return view('master_data.tim.edit', [
            'tim' => $tim,
            'ruanganList' => $ruanganList,
        ]);
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');

        $timList = Tim::query()
            ->with('ruangan:id,kode_ruangan,nama_ruangan')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $searchQuery) use ($search): void {
                    $searchQuery->where('nama_tim', 'like', "%{$search}%")
                        ->orWhereHas('ruangan', function (Builder $ruanganQuery) use ($search): void {
                            $ruanganQuery->where('nama_ruangan', 'like', "%{$search}%")
                                ->orWhere('kode_ruangan', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('nama_tim')
            ->paginate(8)
            ->withQueryString();

        return view('master_data.tim.index', [
            'timList' => $timList,
            'search' => $search,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Tim::create($this->validatedData($request));

        return to_route('master-data.tim.index')
            ->with('status', 'Data tim berhasil ditambahkan.');
    }

    public function update(Request $request, Tim $tim): RedirectResponse
    {
        $validated = $this->validatedData($request);

        DB::transaction(function () use ($tim, $validated): void {
            $tim->update($validated);

            Pegawai::query()
                ->where('tim_id', $tim->id)
                ->update(['ruangan_id' => $tim->ruangan_id]);
        });

        return to_route('master-data.tim.index')
            ->with('status', 'Data tim berhasil diperbarui.');
    }

    public function destroy(Tim $tim): RedirectResponse
    {
        if (Pegawai::query()->where('tim_id', $tim->id)->exists()) {
            return to_route('master-data.tim.index')
                ->with('status', 'Tim tidak dapat dihapus karena masih digunakan oleh pegawai.');
        }

        $tim->delete();

        return to_route('master-data.tim.index')
            ->with('status', 'Data tim berhasil dihapus.');
    }

    /**
     * @return array{nama_tim: string, ruangan_id: int}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_tim' => ['required', 'string', 'max:255'],
            'ruangan_id' => ['required', 'integer', 'exists:ruangans,id'],
        ]);
    }
}
