<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Supervisi' }}</title>
    @vite(['resources/css/app.css'])
    @livewireStyles
</head>
<body class="min-h-screen bg-stone-100 text-stone-800 antialiased">
    <div class="min-h-screen md:flex">
        <aside class="hidden w-64 shrink-0 flex-col bg-stone-900 text-stone-100 md:flex">
            <div class="border-b border-white/10 px-6 py-6">
                <div class="flex items-center gap-3">
                    <div class="grid size-10 place-items-center rounded-xl bg-emerald-500 overflow-hidden shadow">
                        <img src="{{ asset('rsud.jpeg') }}" alt="Logo" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h1 class="font-semibold tracking-wide">Supervisi Apps</h1>
                        <p class="text-xs text-stone-400">RSUD Kepahiang</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 space-y-6 px-3 py-6" aria-label="Navigasi utama">
                <div>
                    <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-widest text-stone-500">Menu</p>
                    <a href="{{ route('dashboard') }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('dashboard') ? 'bg-emerald-500/15 font-medium text-emerald-300' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                        <span aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M3 6a3 3 0 0 1 3-3h2.25a3 3 0 0 1 3 3v2.25a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V6Zm9.75 0a3 3 0 0 1 3-3H18a3 3 0 0 1 3 3v2.25a3 3 0 0 1-3 3h-2.25a3 3 0 0 1-3-3V6ZM3 15.75a3 3 0 0 1 3-3h2.25a3 3 0 0 1 3 3V18a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3v-2.25Zm9.75 0a3 3 0 0 1 3-3H18a3 3 0 0 1 3 3V18a3 3 0 0 1-3 3h-2.25a3 3 0 0 1-3-3v-2.25Z" clip-rule="evenodd" />
                        </svg>
                        </span> Dashboard</a>
                </div>
                @can('manage-users')
                    <div>
                    <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-widest text-stone-500">Manajemen User</p>
                    <a href="{{ route('manajemen-user.index') }}" aria-current="{{ request()->routeIs('manajemen-user.*') ? 'page' : 'false' }}" class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('manajemen-user.*') ? 'bg-emerald-500/15 font-medium text-emerald-300' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}"><span aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M2.625 6.75a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Zm4.875 0A.75.75 0 0 1 8.25 6h12a.75.75 0 0 1 0 1.5h-12a.75.75 0 0 1-.75-.75ZM2.625 12a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0ZM7.5 12a.75.75 0 0 1 .75-.75h12a.75.75 0 0 1 0 1.5h-12A.75.75 0 0 1 7.5 12Zm-4.875 5.25a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Zm4.875 0a.75.75 0 0 1 .75-.75h12a.75.75 0 0 1 0 1.5h-12a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                        </svg>
                    </span>Daftar User</a>
                </div>
                @endcan
                <div>
                    <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-widest text-stone-500">Master Data</p>

                    <!-- data ruangan -->
                    <a href="{{ route('master-data.ruangan.index') }}" aria-current="{{ request()->routeIs('master-data.ruangan.*') ? 'page' : 'false' }}" class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('master-data.ruangan.*') ? 'bg-emerald-500/15 font-medium text-emerald-300' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}"><span aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd" d="M4.5 2.25a.75.75 0 0 0 0 1.5v16.5h-.75a.75.75 0 0 0 0 1.5h16.5a.75.75 0 0 0 0-1.5h-.75V3.75a.75.75 0 0 0 0-1.5h-15ZM9 6a.75.75 0 0 0 0 1.5h1.5a.75.75 0 0 0 0-1.5H9Zm-.75 3.75A.75.75 0 0 1 9 9h1.5a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM9 12a.75.75 0 0 0 0 1.5h1.5a.75.75 0 0 0 0-1.5H9Zm3.75-5.25A.75.75 0 0 1 13.5 6H15a.75.75 0 0 1 0 1.5h-1.5a.75.75 0 0 1-.75-.75ZM13.5 9a.75.75 0 0 0 0 1.5H15A.75.75 0 0 0 15 9h-1.5Zm-.75 3.75a.75.75 0 0 1 .75-.75H15a.75.75 0 0 1 0 1.5h-1.5a.75.75 0 0 1-.75-.75ZM9 19.5v-2.25a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 .75.75v2.25a.75.75 0 0 1-.75.75h-4.5A.75.75 0 0 1 9 19.5Z" clip-rule="evenodd" />
                    </svg>
                    </span> Data Ruangan
                    </a>

                    <!-- data tim -->
                    <a href="{{ route('master-data.tim.index') }}" aria-current="{{ request()->routeIs('master-data.tim.*') ? 'page' : 'false' }}" class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('master-data.tim.*') ? 'bg-emerald-500/15 font-medium text-emerald-300' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}"><span aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd" d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 6.709 7.498.75.75 0 0 1-.372.568A12.696 12.696 0 0 1 12 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 0 1-.372-.568 6.787 6.787 0 0 1 1.019-4.38Z" clip-rule="evenodd" />
                    <path d="M5.082 14.254a8.287 8.287 0 0 0-1.308 5.135 9.687 9.687 0 0 1-1.764-.44l-.115-.04a.563.563 0 0 1-.373-.487l-.01-.121a3.75 3.75 0 0 1 3.57-4.047ZM20.226 19.389a8.287 8.287 0 0 1-1.308-5.135 3.75 3.75 0 0 1 3.57 4.047l-.01.121a.563.563 0 0 1-.373.486l-.115.04c-.567.2-1.156.349-1.764.441Z" />
                    </svg>
                    </span> Data Tim
                    </a>

                    <!-- data pegawai -->
                    <a href="{{ route('master-data.pegawai.index') }}" aria-current="{{ request()->routeIs('master-data.pegawai.*') ? 'page' : 'false' }}" class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('master-data.pegawai.*') ? 'bg-emerald-500/15 font-medium text-emerald-300' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                        <span aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd" />
                        </svg>
                        </span>
                        Data Pegawai
                    </a>
                </div>

                <div>
                    <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-widest text-stone-500">Kinerja</p>
                    <a href="{{ route('individu.index') }}" aria-current="{{ request()->routeIs('individu.*') ? 'page' : 'false' }}" class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('individu.*') ? 'bg-emerald-500/15 font-medium text-emerald-300' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}"><span aria-hidden="true">
                        <svg class="size-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M5 8a4 4 0 1 1 7.796 1.263l-2.533 2.534A4 4 0 0 1 5 8Zm4.06 5H7a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h2.172a2.999 2.999 0 0 1-.114-1.588l.674-3.372a3 3 0 0 1 .82-1.533L9.06 13Zm9.032-5a2.907 2.907 0 0 0-2.056.852L9.967 14.92a1 1 0 0 0-.273.51l-.675 3.373a1 1 0 0 0 1.177 1.177l3.372-.675a1 1 0 0 0 .511-.273l6.07-6.07a2.91 2.91 0 0 0-.944-4.742A2.907 2.907 0 0 0 18.092 8Z" clip-rule="evenodd"/>
                        </svg>
                    </span> Kinerja Individu</a>
                    @if (Route::has('ruangan.index'))
                        <a href="{{ route('ruangan.index') }}" aria-current="{{ request()->routeIs('ruangan.*') ? 'page' : 'false' }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('ruangan.*') ? 'bg-emerald-500/15 font-medium text-emerald-300' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}"><span aria-hidden="true">
                            <svg class="size-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M8 7V2.221a2 2 0 0 0-.5.365L3.586 6.5a2 2 0 0 0-.365.5H8Zm2 0V2h7a2 2 0 0 1 2 2v.126a5.087 5.087 0 0 0-4.74 1.368v.001l-6.642 6.642a3 3 0 0 0-.82 1.532l-.74 3.692a3 3 0 0 0 3.53 3.53l3.694-.738a3 3 0 0 0 1.532-.82L19 15.149V20a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Z" clip-rule="evenodd"/>
                            <path fill-rule="evenodd" d="M17.447 8.08a1.087 1.087 0 0 1 1.187.238l.002.001a1.088 1.088 0 0 1 0 1.539l-.377.377-1.54-1.542.373-.374.002-.001c.1-.102.22-.182.353-.237Zm-2.143 2.027-4.644 4.644-.385 1.924 1.925-.385 4.644-4.642-1.54-1.54Zm2.56-4.11a3.087 3.087 0 0 0-2.187.909l-6.645 6.645a1 1 0 0 0-.274.51l-.739 3.693a1 1 0 0 0 1.177 1.176l3.693-.738a1 1 0 0 0 .51-.274l6.65-6.646a3.088 3.088 0 0 0-2.185-5.275Z" clip-rule="evenodd"/>
                            </svg>
                        </span> Kinerja Ruangan</a>
                    @else
                        <span aria-disabled="true" class="flex cursor-not-allowed items-center justify-between gap-3 rounded-lg px-3 py-2.5 text-sm text-stone-500">
                            <span class="flex items-center gap-3">
                                <span aria-hidden="true">
                                    <svg class="size-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M8 7V2.221a2 2 0 0 0-.5.365L3.586 6.5a2 2 0 0 0-.365.5H8Zm2 0V2h7a2 2 0 0 1 2 2v.126a5.087 5.087 0 0 0-4.74 1.368v.001l-6.642 6.642a3 3 0 0 0-.82 1.532l-.74 3.692a3 3 0 0 0 3.53 3.53l3.694-.738a3 3 0 0 0 1.532-.82L19 15.149V20a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Z" clip-rule="evenodd"/>
                                    <path fill-rule="evenodd" d="M17.447 8.08a1.087 1.087 0 0 1 1.187.238l.002.001a1.088 1.088 0 0 1 0 1.539l-.377.377-1.54-1.542.373-.374.002-.001c.1-.102.22-.182.353-.237Zm-2.143 2.027-4.644 4.644-.385 1.924 1.925-.385 4.644-4.642-1.54-1.54Zm2.56-4.11a3.087 3.087 0 0 0-2.187.909l-6.645 6.645a1 1 0 0 0-.274.51l-.739 3.693a1 1 0 0 0 1.177 1.176l3.693-.738a1 1 0 0 0 .51-.274l6.65-6.646a3.088 3.088 0 0 0-2.185-5.275Z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                <span>Kinerja Ruangan</span>
                            </span>
                            <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] font-medium text-stone-400">Segera</span>
                        </span>
                    @endif
                </div>
            </nav>

            <div class="border-t border-white/10 px-6 py-4 text-xs text-stone-500 sm:block">Supervisi Apps · RSUD Kepahiang</div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="border-b border-stone-200 bg-white">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <div>
                        <p class="text-sm font-semibold text-stone-800">Sistem Data Supervisi</p>
                        <p class="hidden text-xs text-stone-500 sm:block">Rumah Sakit Umum Daerah Kepahiang</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2 rounded-full bg-stone-100 px-3 py-2 text-sm font-medium text-stone-700">
                            <span class="grid size-7 place-items-center rounded-full bg-emerald-100 text-emerald-700" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                            <span>{{ auth()->user()->name }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg border border-stone-300 px-3 py-2 text-sm font-medium text-stone-600 transition hover:bg-rose-600 hover:text-stone-100 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">Keluar</button>
                        </form>
                    </div>
                </div>

                <div class="px-4 pb-3 md:hidden">
                    <button
                        id="mobile-menu-toggle"
                        type="button"
                        aria-controls="mobile-navigation"
                        aria-expanded="false"
                        aria-label="Buka menu"
                        class="inline-flex items-center gap-2 rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-700 transition-colors duration-200 hover:bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">
                        <span class="relative size-5" aria-hidden="true">
                            <span id="mobile-menu-icon-top" class="absolute left-0 top-1.5 h-0.5 w-5 rounded-full bg-current transition-transform duration-300 ease-in-out motion-reduce:transition-none"></span>
                            <span id="mobile-menu-icon-middle" class="absolute left-0 top-2.75 h-0.5 w-5 rounded-full bg-current transition-opacity duration-200 motion-reduce:transition-none"></span>
                            <span id="mobile-menu-icon-bottom" class="absolute left-0 top-4.25 h-0.5 w-5 rounded-full bg-current transition-transform duration-300 ease-in-out motion-reduce:transition-none"></span>
                        </span>
                        <span>Menu</span>
                    </button>
                </div>

                <nav id="mobile-navigation" class="grid grid-rows-[0fr] border-t border-transparent opacity-0 transition-[grid-template-rows,opacity,border-color] duration-300 ease-in-out md:hidden motion-reduce:transition-none" aria-label="Navigasi mobile" aria-hidden="true" inert>
                    <div class="min-h-0 overflow-hidden">
                        <div class="flex flex-col gap-1 px-4 py-3">
                            <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-widest text-stone-400">Menu</p>
                            <a href="{{ route('dashboard') }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}" class="rounded-lg px-3 py-2 text-sm {{ request()->routeIs('dashboard') ? 'bg-emerald-700 font-semibold text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100' }}">Dashboard</a>
                            @can('manage-users')
                                <p class="px-3 pt-2 pb-1 text-[11px] font-semibold uppercase tracking-widest text-stone-400">Manajemen User</p>
                                <a href="{{ route('manajemen-user.index') }}" aria-current="{{ request()->routeIs('manajemen-user.*') ? 'page' : 'false' }}" class="rounded-lg px-3 py-2 text-sm {{ request()->routeIs('manajemen-user.*') ? 'bg-emerald-700 font-semibold text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100' }}">Daftar User</a>
                            @endcan
                            <p class="px-3 pt-2 pb-1 text-[11px] font-semibold uppercase tracking-widest text-stone-400">Master Data</p>
                            <a href="{{ route('master-data.ruangan.index') }}" aria-current="{{ request()->routeIs('master-data.ruangan.*') ? 'page' : 'false' }}" class="rounded-lg px-3 py-2 text-sm {{ request()->routeIs('master-data.ruangan.*') ? 'bg-emerald-700 font-semibold text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100' }}">Data Ruangan</a>
                            <a href="{{ route('master-data.tim.index') }}" aria-current="{{ request()->routeIs('master-data.tim.*') ? 'page' : 'false' }}" class="rounded-lg px-3 py-2 text-sm {{ request()->routeIs('master-data.tim.*') ? 'bg-emerald-700 font-semibold text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100' }}">Data Tim</a>
                            <a href="{{ route('master-data.pegawai.index') }}" aria-current="{{ request()->routeIs('master-data.pegawai.*') ? 'page' : 'false' }}" class="rounded-lg px-3 py-2 text-sm {{ request()->routeIs('master-data.pegawai.*') ? 'bg-emerald-700 font-semibold text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100' }}">Data Pegawai</a>
                            <p class="px-3 pt-2 pb-1 text-[11px] font-semibold uppercase tracking-widest text-stone-400">Kinerja</p>
                            <a href="{{ route('individu.index') }}" aria-current="{{ request()->routeIs('individu.*') ? 'page' : 'false' }}" class="rounded-lg px-3 py-2 text-sm {{ request()->routeIs('individu.*') ? 'bg-emerald-700 font-semibold text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100' }}">Kinerja Individu</a>
                            @if (Route::has('ruangan.index'))
                                <a href="{{ route('ruangan.index') }}" aria-current="{{ request()->routeIs('ruangan.*') ? 'page' : 'false' }}" class="rounded-lg px-3 py-2 text-sm {{ request()->routeIs('ruangan.*') ? 'bg-emerald-700 font-semibold text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100' }}">Kinerja Ruangan</a>
                            @else
                                <span aria-disabled="true" class="flex cursor-not-allowed items-center justify-between rounded-lg px-3 py-2 text-sm text-stone-400">
                                    <span>Kinerja Ruangan</span>
                                    <span class="rounded-full bg-stone-100 px-2 py-0.5 text-[10px] font-medium text-stone-500">Segera</span>
                                </span>
                            @endif
                        </div>
                    </div>
                </nav>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    @if (session('status'))
        @php($isStatusWarning = str_contains(mb_strtolower(session('status')), 'tidak dapat'))
        <div id="flash-alert" class="fixed right-4 top-4 z-40 flex w-[calc(100%-2rem)] max-w-md items-start gap-3 rounded-xl border {{ $isStatusWarning ? 'border-amber-200 bg-amber-50 text-amber-900' : 'border-emerald-200 bg-white text-stone-800' }} p-4 shadow-lg shadow-stone-900/10 transition duration-200 sm:right-6 sm:top-6" role="{{ $isStatusWarning ? 'alert' : 'status' }}" aria-live="polite">
            <span class="grid size-9 shrink-0 place-items-center rounded-lg {{ $isStatusWarning ? 'bg-amber-100 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}" aria-hidden="true">
                @if ($isStatusWarning)
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M10.3 3.86 2.6 17.2a1.5 1.5 0 0 0 1.3 2.25h16.2a1.5 1.5 0 0 0 1.3-2.25L13.3 3.86a1.5 1.5 0 0 0-3 0Z" /></svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12.75 4.25 4.25L19 7.25" /></svg>
                @endif
            </span>
            <div class="min-w-0 flex-1 pt-0.5">
                <p class="text-sm font-semibold">{{ $isStatusWarning ? 'Data belum dapat diproses' : 'Berhasil' }}</p>
                <p class="mt-1 text-sm leading-5 {{ $isStatusWarning ? 'text-amber-800' : 'text-stone-600' }}">{{ session('status') }}</p>
            </div>
            <button id="flash-alert-close" type="button" class="-mr-1 -mt-1 rounded-md p-1.5 text-stone-400 transition hover:bg-stone-100 hover:text-stone-700 focus:outline-none focus:ring-2 focus:ring-emerald-600" aria-label="Tutup notifikasi">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" /></svg>
            </button>
        </div>
    @endif

    <div id="action-alert" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/50 px-4 py-6 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="action-alert-title" aria-describedby="action-alert-message" aria-hidden="true">
        <div class="w-full max-w-md overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-2xl shadow-stone-950/20">
            <div class="p-6 sm:p-7">
                <div id="action-alert-icon" class="mb-5 grid size-12 place-items-center rounded-xl bg-emerald-50 text-emerald-700">
                    <svg id="action-alert-save-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12.75 9.25 17 19 7.25" /></svg>
                    <svg id="action-alert-delete-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="hidden size-6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12m-10 0 .7 12h6.6L16 7M9 7V4h6v3m-5 4v5m4-5v5" /></svg>
                </div>
                <h2 id="action-alert-title" class="text-lg font-semibold text-stone-900">Konfirmasi tindakan</h2>
                <p id="action-alert-message" class="mt-2 text-sm leading-6 text-stone-600"></p>
                <div id="action-alert-loading" class="mt-5 hidden items-center gap-3 rounded-lg bg-stone-50 px-4 py-3 text-sm text-stone-600" role="status" aria-live="polite"><span class="size-5 animate-spin rounded-full border-2 border-emerald-200 border-t-emerald-700" aria-hidden="true"></span><span id="action-alert-loading-message">Memproses data...</span></div>
            </div>
            <div id="action-alert-actions" class="flex flex-col-reverse gap-2 border-t border-stone-100 bg-stone-50/80 px-6 py-4 sm:flex-row sm:justify-end sm:px-7">
                <button id="action-alert-cancel" type="button" class="rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-100 focus:outline-none focus:ring-2 focus:ring-stone-400 focus:ring-offset-2">Batal</button>
                <button id="action-alert-confirm" type="button" class="rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">Ya, lanjutkan</button>
            </div>
        </div>
    </div>

    <script>
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileNavigation = document.getElementById('mobile-navigation');
        const mobileMenuIconTop = document.getElementById('mobile-menu-icon-top');
        const mobileMenuIconMiddle = document.getElementById('mobile-menu-icon-middle');
        const mobileMenuIconBottom = document.getElementById('mobile-menu-icon-bottom');
        mobileMenuToggle?.addEventListener('click', () => {
            const isExpanded = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
            const shouldExpand = !isExpanded;

            mobileMenuToggle.setAttribute('aria-expanded', String(shouldExpand));
            mobileMenuToggle.setAttribute('aria-label', shouldExpand ? 'Tutup menu' : 'Buka menu');
            mobileNavigation.setAttribute('aria-hidden', String(!shouldExpand));
            mobileNavigation.toggleAttribute('inert', !shouldExpand);
            mobileNavigation.classList.toggle('grid-rows-[0fr]', !shouldExpand);
            mobileNavigation.classList.toggle('grid-rows-[1fr]', shouldExpand);
            mobileNavigation.classList.toggle('border-transparent', !shouldExpand);
            mobileNavigation.classList.toggle('border-stone-200', shouldExpand);
            mobileNavigation.classList.toggle('opacity-0', !shouldExpand);
            mobileNavigation.classList.toggle('opacity-100', shouldExpand);
            mobileMenuIconTop.classList.toggle('translate-y-[6px]', shouldExpand);
            mobileMenuIconTop.classList.toggle('rotate-45', shouldExpand);
            mobileMenuIconMiddle.classList.toggle('opacity-0', shouldExpand);
            mobileMenuIconBottom.classList.toggle('-translate-y-[6px]', shouldExpand);
            mobileMenuIconBottom.classList.toggle('-rotate-45', shouldExpand);
        });

        const actionAlert = document.getElementById('action-alert');
        const actionAlertTitle = document.getElementById('action-alert-title');
        const actionAlertMessage = document.getElementById('action-alert-message');
        const actionAlertIcon = document.getElementById('action-alert-icon');
        const actionAlertSaveIcon = document.getElementById('action-alert-save-icon');
        const actionAlertDeleteIcon = document.getElementById('action-alert-delete-icon');
        const actionAlertActions = document.getElementById('action-alert-actions');
        const actionAlertLoading = document.getElementById('action-alert-loading');
        const actionAlertLoadingMessage = document.getElementById('action-alert-loading-message');
        const actionAlertCancel = document.getElementById('action-alert-cancel');
        const actionAlertConfirm = document.getElementById('action-alert-confirm');
        let pendingForm = null;
        let pendingSubmitter = null;
        let allowConfirmedSubmission = false;

        const closeActionAlert = () => {
            actionAlert.classList.add('hidden');
            actionAlert.classList.remove('flex');
            actionAlert.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
            pendingSubmitter?.focus();
            pendingForm = null;
            pendingSubmitter = null;
        };

        document.querySelectorAll('form[data-confirm-action]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (allowConfirmedSubmission) {
                    allowConfirmedSubmission = false;

                    return;
                }

                event.preventDefault();
                pendingForm = form;
                pendingSubmitter = event.submitter;

                const action = form.dataset.confirmAction;
                const isDelete = action === 'delete';
                const subject = form.dataset.confirmSubject || 'data ini';
                const operation = action === 'create' ? 'menambahkan' : (action === 'edit' ? 'memperbarui' : 'menghapus');

                actionAlertTitle.textContent = isDelete ? 'Hapus data ini?' : (action === 'create' ? 'Tambahkan data?' : 'Simpan perubahan?');
                actionAlertMessage.textContent = isDelete
                    ? `Data ${subject} akan dihapus dan tidak dapat dipulihkan.`
                    : `Pastikan informasi sudah benar sebelum ${operation} data.`;
                actionAlertConfirm.textContent = isDelete ? 'Ya, hapus data' : (action === 'create' ? 'Ya, tambahkan' : 'Ya, simpan perubahan');
                actionAlertConfirm.classList.toggle('bg-rose-600', isDelete);
                actionAlertConfirm.classList.toggle('hover:bg-rose-700', isDelete);
                actionAlertConfirm.classList.toggle('focus:ring-rose-500', isDelete);
                actionAlertConfirm.classList.toggle('bg-emerald-700', !isDelete);
                actionAlertConfirm.classList.toggle('hover:bg-emerald-800', !isDelete);
                actionAlertConfirm.classList.toggle('focus:ring-emerald-600', !isDelete);
                actionAlertIcon.classList.toggle('bg-rose-50', isDelete);
                actionAlertIcon.classList.toggle('text-rose-700', isDelete);
                actionAlertIcon.classList.toggle('bg-emerald-50', !isDelete);
                actionAlertIcon.classList.toggle('text-emerald-700', !isDelete);
                actionAlertSaveIcon.classList.toggle('hidden', isDelete);
                actionAlertDeleteIcon.classList.toggle('hidden', !isDelete);
                actionAlertActions.classList.remove('hidden');
                actionAlertLoading.classList.add('hidden');
                actionAlertLoading.classList.remove('flex');
                actionAlert.classList.remove('hidden');
                actionAlert.classList.add('flex');
                actionAlert.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
                actionAlertCancel.focus();
            });
        });

        actionAlertCancel.addEventListener('click', closeActionAlert);
        actionAlert.addEventListener('click', (event) => {
            if (event.target === actionAlert) {
                closeActionAlert();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !actionAlert.classList.contains('hidden') && actionAlertLoading.classList.contains('hidden')) {
                closeActionAlert();
            }
        });
        actionAlertConfirm.addEventListener('click', () => {
            if (!pendingForm) {
                return;
            }

            const action = pendingForm.dataset.confirmAction;
            const operation = action === 'create' ? 'menambahkan' : (action === 'edit' ? 'menyimpan perubahan' : 'menghapus');
            actionAlertTitle.textContent = 'Sedang memproses data';
            actionAlertMessage.textContent = 'Mohon tunggu sebentar, perubahan sedang diproses.';
            actionAlertActions.classList.add('hidden');
            actionAlertLoading.classList.remove('hidden');
            actionAlertLoading.classList.add('flex');
            actionAlertLoadingMessage.textContent = `Sedang ${operation} data...`;
            allowConfirmedSubmission = true;

            if (pendingSubmitter) {
                pendingForm.requestSubmit(pendingSubmitter);
            } else {
                pendingForm.requestSubmit();
            }
        });

        const flashAlert = document.getElementById('flash-alert');
        const flashAlertClose = document.getElementById('flash-alert-close');
        if (flashAlert && flashAlertClose) {
            const dismissFlashAlert = () => {
                flashAlert.classList.add('translate-x-3', 'opacity-0');
                window.setTimeout(() => flashAlert.remove(), 200);
            };

            flashAlertClose.addEventListener('click', dismissFlashAlert);
            window.setTimeout(dismissFlashAlert, 6000);
        }
    </script>

    @livewireScripts
</body>
</html>
