<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Life OS')</title>

    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-900">

<x-flash />

<div class="flex min-h-screen"
     x-data="{
         open: window.innerWidth >= 1024
             ? localStorage.getItem('sidebar') !== 'closed'
             : false,
         isMobile: window.innerWidth < 1024,
         addDomainOpen: {{ old('domain_create_form') ? 'true' : 'false' }},
         domainColor: '{{ old('color', '#22D3EE') }}',
         toggle() {
             if (this.isMobile) return;
             this.open = !this.open;
             localStorage.setItem('sidebar', this.open ? 'open' : 'closed');
         },
     }"
     @resize.window.debounce.200ms="
         isMobile = window.innerWidth < 1024;
         open = isMobile ? false : localStorage.getItem('sidebar') !== 'closed';
     "
     @open-add-domain.window="addDomainOpen = true; $nextTick(() => $refs.domainNameInput?.focus())">

    <aside class="fixed left-0 top-0 z-20 flex h-screen shrink-0 flex-col overflow-hidden border-r border-slate-800 bg-slate-950 text-slate-300 transition-all duration-200"
           :style="(open && !isMobile) ? 'width: 15rem' : 'width: 4.25rem'">

        <div class="flex h-14 shrink-0 items-center border-b border-slate-800 px-3"
             :class="(open && !isMobile) ? 'justify-between' : 'justify-center'">
            <a x-show="open && !isMobile" href="{{ route('home') }}"
               class="flex items-center gap-2 whitespace-nowrap text-sm font-semibold uppercase tracking-[0.22em] text-white">
                <span class="h-2.5 w-2.5 rounded-full bg-cyan-400 shadow-[0_0_18px_rgba(34,211,238,0.75)]"></span>
                Life OS
            </a>

            <a x-show="!open || isMobile" href="{{ route('home') }}"
               class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-white text-xs font-bold text-slate-950"
               title="Dashboard">
                LO
            </a>

            <button x-show="open && !isMobile" @click="toggle()"
                    class="rounded-md p-1.5 text-slate-500 transition hover:bg-slate-900 hover:text-slate-200"
                    title="Reduire la sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>
        </div>

        <div x-show="!open && !isMobile" class="flex justify-center border-b border-slate-800 px-3 py-2">
            <button @click="toggle()"
                    class="rounded-md p-1.5 text-slate-500 transition hover:bg-slate-900 hover:text-slate-200"
                    title="Elargir la sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        <div class="shrink-0 border-b border-slate-800 px-3 py-3">
            <div class="flex items-center rounded-md bg-slate-900/80 px-2 py-2"
                 :class="(open && !isMobile) ? 'justify-between gap-2' : 'justify-center'">
                <span x-show="open && !isMobile" class="truncate text-xs font-medium text-slate-200">
                    {{ auth()->user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" title="Se deconnecter"
                            class="flex items-center text-slate-500 transition hover:text-red-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto overflow-x-hidden px-2 py-3">
            <a href="{{ route('home') }}" title="Dashboard"
               class="flex items-center rounded-md py-2 text-sm font-medium transition"
               :class="(open && !isMobile) ? 'gap-2.5 px-3' : 'justify-center px-0'"
               @class([
                   'bg-cyan-400 text-slate-950' => request()->routeIs('home'),
                   'text-slate-400 hover:bg-slate-900 hover:text-white' => !request()->routeIs('home'),
               ])>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span x-show="open && !isMobile" class="whitespace-nowrap">Dashboard</span>
            </a>

            <a href="{{ route('schedule.index') }}" title="Emploi du temps"
               class="flex items-center rounded-md py-2 text-sm font-medium transition"
               :class="(open && !isMobile) ? 'gap-2.5 px-3' : 'justify-center px-0'"
               @class([
                   'bg-violet-400 text-slate-950' => request()->routeIs('schedule.*'),
                   'text-slate-400 hover:bg-slate-900 hover:text-white' => !request()->routeIs('schedule.*'),
               ])>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span x-show="open && !isMobile" class="whitespace-nowrap">Emploi du temps</span>
            </a>

            <div class="pt-4" :class="(open && !isMobile) ? 'px-3' : 'px-0'">
                <span x-show="open && !isMobile" class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-600">
                    Domaines
                </span>
                <span x-show="!open || isMobile" class="mx-auto block h-px w-6 bg-slate-800"></span>
            </div>

            @foreach ($sidebarDomains as $sideDomain)
            @php
                $isCurrentDomain = request()->routeIs('domains.*') && request()->route('domain')?->id === $sideDomain->id;
            @endphp
            <a href="{{ route('domains.show', $sideDomain) }}"
               title="{{ $sideDomain->name }}"
               class="flex items-center rounded-md py-2 text-sm font-medium transition"
               :class="(open && !isMobile) ? 'gap-2.5 px-3' : 'justify-center px-0'"
               @class([
                   'bg-slate-900 text-white' => $isCurrentDomain,
                   'text-slate-400 hover:bg-slate-900 hover:text-white' => ! $isCurrentDomain,
               ])>
                <span class="h-2.5 w-2.5 shrink-0 rounded-full ring-1 ring-white/10"
                      style="background-color: {{ $sideDomain->color }};"></span>
                <span x-show="open && !isMobile" class="truncate">{{ $sideDomain->name }}</span>
            </a>
            @endforeach

            <button onclick="window.dispatchEvent(new CustomEvent('open-add-domain'))"
                    title="Ajouter un domaine"
                    class="mt-2 flex w-full items-center rounded-md border border-dashed border-slate-800 py-2 text-sm text-slate-500 transition hover:border-slate-600 hover:bg-slate-900 hover:text-slate-200"
                    :class="(open && !isMobile) ? 'gap-2 px-3' : 'justify-center px-0'">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span x-show="open && !isMobile" class="whitespace-nowrap">Ajouter</span>
            </button>
        </nav>

        <div class="shrink-0 border-t border-slate-800 px-2 py-3">
            <a href="{{ route('settings.index') }}" title="Parametres"
               class="flex items-center rounded-md py-2 text-sm font-medium transition"
               :class="(open && !isMobile) ? 'gap-2.5 px-3' : 'justify-center px-0'"
               @class([
                   'bg-amber-300 text-slate-950' => request()->routeIs('settings.*'),
                   'text-slate-400 hover:bg-slate-900 hover:text-white' => !request()->routeIs('settings.*'),
               ])>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span x-show="open && !isMobile" class="whitespace-nowrap">Parametres</span>
            </a>
        </div>
    </aside>

    <main class="min-h-screen flex-1 transition-all duration-200"
          :style="(open && !isMobile) ? 'margin-left: 15rem' : 'margin-left: 4.25rem'">
        @yield('content')
    </main>

    <div x-show="addDomainOpen"
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 px-4 backdrop-blur-sm"
         @keydown.escape.window="addDomainOpen = false"
         @click.self="addDomainOpen = false">
        <div x-show="addDomainOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-3 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-3 scale-95"
             class="w-full max-w-lg overflow-hidden rounded-xl border border-white/60 bg-white/95 shadow-2xl shadow-slate-950/20 backdrop-blur">

            <div class="h-1 bg-gradient-to-r from-cyan-400 via-violet-400 to-pink-300"></div>

            <div class="border-b border-slate-200 px-5 py-4">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Nouveau domaine</p>
                        <h2 class="mt-1 text-lg font-semibold text-slate-950">Ajouter un espace de vie</h2>
                        <p class="mt-1 text-sm text-slate-500">Cree un domaine pour regrouper tes objectifs, taches et notes.</p>
                    </div>
                    <button type="button"
                            @click="addDomainOpen = false"
                            class="rounded-md p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <form method="POST" action="{{ route('domains.store') }}" class="space-y-5 px-5 py-5">
                @csrf
                <input type="hidden" name="domain_create_form" value="1">

                <div>
                    <label for="new-domain-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nom du domaine</label>
                    <input id="new-domain-name"
                           x-ref="domainNameInput"
                           type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           maxlength="100"
                           placeholder="Ex : Sante, Business, Famille..."
                           class="w-full rounded-lg border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-cyan-400 focus:ring-cyan-400">
                    @error('name')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new-domain-color" class="mb-1.5 block text-sm font-medium text-slate-700">Couleur</label>
                    <div class="flex items-center gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <input id="new-domain-color"
                               type="color"
                               name="color"
                               x-model="domainColor"
                               value="{{ old('color', '#22D3EE') }}"
                               class="h-10 w-14 cursor-pointer rounded-md border border-slate-200 bg-white p-1">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-slate-800">Couleur du domaine</p>
                            <p class="text-xs text-slate-500">Elle sera utilisee dans le dashboard, les objectifs et le planning.</p>
                        </div>
                        <span class="h-8 w-8 rounded-md border border-white shadow-sm" :style="`background-color: ${domainColor}`"></span>
                    </div>
                    @error('color')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-200 pt-4">
                    <button type="button"
                            @click="addDomainOpen = false"
                            class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Annuler
                    </button>
                    <button type="submit"
                            class="rounded-lg px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:opacity-90"
                            :style="`background: linear-gradient(135deg, ${domainColor}, #0f172a)`">
                        Creer le domaine
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
