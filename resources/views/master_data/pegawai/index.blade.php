<x-component.sidebar>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-medium text-emerald-700">Master Data</p>
            <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Data Pegawai</h1>
            <p class="mt-1 text-sm text-stone-500">Daftar pegawai yang terdaftar untuk kegiatan supervisi.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('master-data.pegawai.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                </svg>
                Tambah Pegawai
            </a>
        </div>
    </div>

    <section class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="pegawai-list-title">
        <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
            <h2 id="pegawai-list-title" class="text-lg font-semibold text-stone-900">Daftar Pegawai</h2>
            <p class="mt-1 text-sm text-stone-500">Informasi identitas dan unit kerja pegawai.</p>
            <form method="GET" action="{{ route('master-data.pegawai.index') }}" class="mt-4 flex flex-col gap-2 sm:flex-row">
                <label for="pegawai-search" class="sr-only">Cari pegawai</label>
                <input id="pegawai-search" name="search" type="search" value="{{ $search }}" maxlength="100" placeholder="Cari nama pegawai, ruangan, atau tim..." class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100 sm:max-w-md">
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('master-data.pegawai.index') }}" class="inline-flex justify-center rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if ($pegawaiList->isEmpty())
            <div class="px-5 py-14 text-center sm:px-6">
                <span class="mx-auto mb-4 grid size-12 place-items-center rounded-full bg-emerald-50 text-emerald-700" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                <path fill-rule="evenodd" d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 6.709 7.498.75.75 0 0 1-.372.568A12.696 12.696 0 0 1 12 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 0 1-.372-.568 6.787 6.787 0 0 1 1.019-4.38Z" clip-rule="evenodd" />
                                <path d="M5.082 14.254a8.287 8.287 0 0 0-1.308 5.135 9.687 9.687 0 0 1-1.764-.44l-.115-.04a.563.563 0 0 1-.373-.487l-.01-.121a3.75 3.75 0 0 1 3.57-4.047ZM20.226 19.389a8.287 8.287 0 0 1-1.308-5.135 3.75 3.75 0 0 1 3.57 4.047l-.01.121a.563.563 0 0 1-.373.486l-.115.04c-.567.2-1.156.349-1.764.441Z" />
                            </svg>
                </span>
                <h3 class="text-sm font-semibold text-stone-900">{{ $search !== '' ? 'Pegawai tidak ditemukan' : 'Belum ada data pegawai' }}</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-stone-500">{{ $search !== '' ? 'Coba gunakan kata kunci lain.' : 'Data pegawai yang ditambahkan akan tampil di halaman ini.' }}</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium sm:px-6">Nama Pegawai</th>
                            <th scope="col" class="px-5 py-3 font-medium">Ruangan</th>
                            <th scope="col" class="px-5 py-3 font-medium">Tim</th>
                            <th scope="col" class="px-5 py-3 font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($pegawaiList as $pegawai)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4 font-medium text-stone-900 sm:px-6">{{ $pegawai->nama_pegawai }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-stone-600">{{ $pegawai->masterRuangan?->nama_ruangan ?? $pegawai->getAttribute('ruangan') ?? '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-stone-600">{{ $pegawai->masterTim?->nama_tim ?? $pegawai->getAttribute('tim') ?? '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('master-data.pegawai.edit', $pegawai) }}" aria-label="Edit pegawai {{ $pegawai->nama_pegawai }}" title="Edit pegawai" class="font-semibold text-emerald-700 hover:text-emerald-900">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('master-data.pegawai.destroy', $pegawai) }}" data-confirm-action="delete" data-confirm-subject="pegawai {{ $pegawai->nama_pegawai }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus pegawai {{ $pegawai->nama_pegawai }}" title="Hapus pegawai" class="font-semibold text-rose-600 hover:text-rose-800">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($pegawaiList->hasPages())
                <div class="border-t border-stone-200 px-5 py-4 sm:px-6">
                    {{ $pegawaiList->links() }}
                </div>
            @endif
        @endif
    </section>
</x-component.sidebar>
