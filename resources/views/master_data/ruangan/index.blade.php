<x-component.sidebar>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-medium text-emerald-700">Master Data</p>
            <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Data Ruangan</h1>
            <p class="mt-1 text-sm text-stone-500">Daftar ruangan yang digunakan dalam kegiatan supervisi.</p>
        </div>
        @can('manage-ruangan-tim')
            <a href="{{ route('master-data.ruangan.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" /></svg>
                Tambah Ruangan
            </a>
        @endcan
    </div>

    <section class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="ruangan-list-title">
        <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
            <h2 id="ruangan-list-title" class="text-lg font-semibold text-stone-900">Daftar Ruangan</h2>
            <p class="mt-1 text-sm text-stone-500">Kode, nama, dan keterangan ruangan.</p>
            <form method="GET" action="{{ route('master-data.ruangan.index') }}" class="mt-4 flex flex-col gap-2 sm:flex-row">
                <label for="ruangan-search" class="sr-only">Cari ruangan</label>
                <input id="ruangan-search" name="search" type="search" value="{{ $search }}" maxlength="100" placeholder="Cari kode, nama, atau keterangan ruangan..." class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100 sm:max-w-md">
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('master-data.ruangan.index') }}" class="inline-flex justify-center rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if ($ruanganList->isEmpty())
            <div class="px-5 py-14 text-center sm:px-6">
                <span class="mx-auto mb-4 grid size-12 place-items-center rounded-full bg-emerald-50 text-emerald-700" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6"><path fill-rule="evenodd" d="M4.5 2.25a.75.75 0 0 0 0 1.5v16.5h-.75a.75.75 0 0 0 0 1.5h16.5a.75.75 0 0 0 0-1.5h-.75V3.75a.75.75 0 0 0 0-1.5h-15ZM9 6a.75.75 0 0 0 0 1.5h1.5a.75.75 0 0 0 0-1.5H9Zm-.75 3.75A.75.75 0 0 1 9 9h1.5a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM9 12a.75.75 0 0 0 0 1.5h1.5a.75.75 0 0 0 0-1.5H9Zm3.75-5.25A.75.75 0 0 1 13.5 6H15a.75.75 0 0 1 0 1.5h-1.5a.75.75 0 0 1-.75-.75ZM13.5 9a.75.75 0 0 0 0 1.5H15A.75.75 0 0 0 15 9h-1.5Zm-.75 3.75a.75.75 0 0 1 .75-.75H15a.75.75 0 0 1 0 1.5h-1.5a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" /></svg>
                </span>
                <h3 class="text-sm font-semibold text-stone-900">{{ $search !== '' ? 'Ruangan tidak ditemukan' : 'Belum ada data ruangan' }}</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-stone-500">{{ $search !== '' ? 'Coba gunakan kata kunci lain.' : 'Tambahkan ruangan agar datanya tampil di halaman ini.' }}</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium sm:px-6">Kode Ruangan</th>
                            <th scope="col" class="px-5 py-3 font-medium">Nama Ruangan</th>
                            <th scope="col" class="px-5 py-3 font-medium">Keterangan</th>
                            @can('manage-ruangan-tim')
                                <th scope="col" class="px-5 py-3 font-medium">Aksi</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($ruanganList as $ruangan)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4 font-medium text-stone-900 sm:px-6">{{ $ruangan->kode_ruangan }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-stone-600">{{ $ruangan->nama_ruangan }}</td>
                                <td class="px-5 py-4 text-stone-600">{{ $ruangan->keterangan ?: '—' }}</td>
                                @can('manage-ruangan-tim')
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('master-data.ruangan.edit', $ruangan) }}" aria-label="Edit ruangan {{ $ruangan->nama_ruangan }}" title="Edit ruangan" class="font-semibold text-emerald-700 hover:text-emerald-900">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                </svg>
                                            </a>
                                            <form method="POST" action="{{ route('master-data.ruangan.destroy', $ruangan) }}" data-confirm-action="delete" data-confirm-subject="ruangan {{ $ruangan->nama_ruangan }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="Hapus ruangan {{ $ruangan->nama_ruangan }}" title="Hapus ruangan" class="font-semibold text-rose-600 hover:text-rose-800">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endcan
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($ruanganList->hasPages())
                <div class="border-t border-stone-200 px-5 py-4 sm:px-6">{{ $ruanganList->links() }}</div>
            @endif
        @endif
    </section>
</x-component.sidebar>
