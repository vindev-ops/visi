<x-component.sidebar>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-medium text-emerald-700">Manajemen User</p>
            <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Daftar User</h1>
            <p class="mt-1 text-sm text-stone-500">Kelola akun, peran, dan status akses pengguna.</p>
        </div>
        <a href="{{ route('manajemen-user.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" /></svg>
            Tambah User
        </a>
    </div>

    <section class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm" aria-labelledby="user-list-title">
        <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
            <h2 id="user-list-title" class="text-lg font-semibold text-stone-900">Akun Pengguna</h2>
            <p class="mt-1 text-sm text-stone-500">Kata sandi tidak ditampilkan pada daftar ini.</p>
            <form method="GET" action="{{ route('manajemen-user.index') }}" class="mt-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_auto_auto_auto]">
                <label class="sr-only" for="search">Cari nama atau email</label>
                <input id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama atau email" class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                <label class="sr-only" for="role">Filter peran</label>
                <select id="role" name="role" class="rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Semua peran</option>
                    <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
                    <option value="petugas" @selected(($filters['role'] ?? '') === 'petugas')>Petugas</option>
                </select>
                <label class="sr-only" for="status">Filter status</label>
                <select id="status" name="status" class="rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 shadow-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Semua status</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Nonaktif</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800">Filter</button>
                    @if (filled($filters['search'] ?? null) || filled($filters['role'] ?? null) || filled($filters['status'] ?? null))
                        <a href="{{ route('manajemen-user.index') }}" class="inline-flex justify-center rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if ($userList->isEmpty())
            <div class="px-5 py-14 text-center sm:px-6">
                <span class="mx-auto mb-4 grid size-12 place-items-center rounded-full bg-emerald-50 text-emerald-700" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd" />
                    </svg>
                </span>
                <h3 class="text-sm font-semibold text-stone-900">Belum ada akun yang cocok</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-stone-500">Ubah filter atau tambahkan akun pengguna baru.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-160 text-left text-sm">
                    <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium sm:px-6">Nama</th>
                            <th scope="col" class="px-5 py-3 font-medium">Email</th>
                            <th scope="col" class="px-5 py-3 font-medium">Peran</th>
                            <th scope="col" class="px-5 py-3 font-medium">Status</th>
                            <th scope="col" class="px-5 py-3 font-medium">Dibuat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($userList as $user)
                            <tr>
                                <td class="px-5 py-4 font-medium text-stone-900 sm:px-6">{{ $user->name }}</td>
                                <td class="px-5 py-4 text-stone-600">{{ $user->email }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $user->role === 'admin' ? 'bg-emerald-100 text-emerald-800 ring-emerald-600/20' : 'bg-stone-100 text-stone-700 ring-stone-600/20' }}">{{ $user->role === 'admin' ? 'Admin' : 'Petugas' }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $user->is_active ? 'bg-emerald-100 text-emerald-800 ring-emerald-600/20' : 'bg-rose-100 text-rose-800 ring-rose-600/20' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="px-5 py-4 text-stone-600">{{ $user->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($userList->hasPages())
                <div class="border-t border-stone-200 px-5 py-4 sm:px-6">{{ $userList->links() }}</div>
            @endif
        @endif
    </section>
</x-component.sidebar>
