@extends('layouts.app')

@section('title', 'Modifier ' . $domain->name . ' - Life OS')

@section('content')
@php
    $presetColors = ['#534AB7', '#0F766E', '#D97706', '#DC2626', '#2563EB', '#059669', '#C2410C', '#BE185D'];
@endphp

<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        <div
            x-data="{
                name: @js(old('name', $domain->name)),
                color: @js(old('color', $domain->color)),
                presets: @js($presetColors),
            }"
            class="space-y-6"
        >
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-[0_20px_60px_-45px_rgba(15,23,42,0.45)]">
                <div
                    class="relative overflow-hidden px-6 py-8 sm:px-8 lg:px-10"
                    :style="`background:
                        radial-gradient(circle at top right, ${color}30, transparent 36%),
                        linear-gradient(135deg, #0f172a 0%, #111827 42%, #1e293b 100%)`"
                >
                    <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.05)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.05)_1px,transparent_1px)] bg-[size:32px_32px] opacity-30"></div>

                    <div class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                        <div class="max-w-2xl">
                            <a
                                href="{{ route('domains.show', $domain) }}"
                                class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-slate-200 transition hover:bg-white/10"
                            >
                                Retour au domaine
                            </a>

                            <div class="mt-5 flex items-start gap-4">
                                <span
                                    class="mt-1 h-4 w-4 shrink-0 rounded-full ring-4 ring-white/10"
                                    :style="`background-color: ${color}`"
                                ></span>

                                <div>
                                    <p class="text-sm font-medium text-slate-300">Edition du domaine</p>
                                    <h1 class="mt-2 text-3xl font-semibold tracking-tight text-white sm:text-4xl">
                                        <span x-text="name || 'Nouveau nom du domaine'"></span>
                                    </h1>
                                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
                                        Reprends l'identite de ce domaine avec une presentation plus claire, plus elegante et plus facile a parcourir.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="w-full max-w-sm rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-300">Apercu</p>

                            <div class="mt-4 rounded-2xl bg-slate-950/55 p-5 shadow-inner shadow-black/20">
                                <div class="flex items-center gap-3">
                                    <span class="h-3.5 w-3.5 rounded-full" :style="`background-color: ${color}`"></span>
                                    <span class="truncate text-sm font-semibold text-white" x-text="name || 'Nom du domaine'"></span>
                                </div>

                                <div class="mt-5 grid grid-cols-3 gap-3">
                                    <div class="rounded-2xl border border-white/5 bg-white/5 p-3">
                                        <p class="text-[11px] uppercase tracking-wide text-slate-400">Focus</p>
                                        <p class="mt-2 text-xl font-semibold text-white">92</p>
                                    </div>
                                    <div class="rounded-2xl border border-white/5 bg-white/5 p-3">
                                        <p class="text-[11px] uppercase tracking-wide text-slate-400">Serie</p>
                                        <p class="mt-2 text-xl font-semibold text-white">14j</p>
                                    </div>
                                    <div class="rounded-2xl border border-white/5 bg-white/5 p-3">
                                        <p class="text-[11px] uppercase tracking-wide text-slate-400">Etat</p>
                                        <p class="mt-2 text-sm font-semibold" :style="`color: ${color}`">Actif</p>
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <div class="mb-2 flex items-center justify-between text-xs text-slate-400">
                                        <span>Progression visuelle</span>
                                        <span>72%</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-white/10">
                                        <div class="h-2 rounded-full transition-all duration-300" :style="`width:72%; background-color:${color}`"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 shadow-sm">
                    <p class="mb-2 font-semibold">Le formulaire contient des erreurs.</p>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>- {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(320px,0.85fr)]">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-[0_20px_60px_-45px_rgba(15,23,42,0.45)] sm:p-8">
                    <div class="mb-8 flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Identite du domaine</p>
                            <p class="mt-1 text-sm leading-6 text-slate-500">
                                Mets a jour le nom et la couleur principale utilises dans tout l'espace de travail.
                            </p>
                        </div>

                        <div class="hidden rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-right sm:block">
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Couleur active</p>
                            <p class="mt-2 text-sm font-semibold text-slate-700" x-text="color"></p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('domains.update', $domain) }}" class="space-y-8">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-2">
                            <label for="name" class="text-sm font-medium text-slate-700">
                                Nom du domaine
                            </label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                x-model="name"
                                value="{{ old('name', $domain->name) }}"
                                required
                                maxlength="100"
                                placeholder="Ex : Sante, Business, Lecture..."
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:bg-white focus:ring-0 @error('name') border-red-300 bg-red-50/50 @enderror"
                            >
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <p class="text-slate-500">Choisis un libelle simple, facile a reperer dans la sidebar.</p>
                                <span class="shrink-0 text-slate-400">
                                    <span x-text="name.length"></span>/100
                                </span>
                            </div>
                            @error('name')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="color" class="text-sm font-medium text-slate-700">
                                    Couleur principale
                                </label>
                                <p class="mt-1 text-sm text-slate-500">
                                    Cette couleur sera reprise sur les cartes, indicateurs et elements de progression du domaine.
                                </p>
                            </div>

                            <div class="grid gap-4 rounded-3xl border border-slate-200 bg-slate-50 p-4 sm:grid-cols-[120px_minmax(0,1fr)] sm:p-5">
                                <div class="flex flex-col items-center justify-center rounded-2xl bg-white p-4 shadow-sm">
                                    <input
                                        id="color"
                                        type="color"
                                        name="color"
                                        x-model="color"
                                        value="{{ old('color', $domain->color) }}"
                                        class="h-20 w-20 cursor-pointer rounded-2xl border-none bg-transparent p-0"
                                    >
                                    <span class="mt-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Couleur</span>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Palette rapide</p>
                                        <div class="mt-3 flex flex-wrap gap-3">
                                            <template x-for="preset in presets" :key="preset">
                                                <button
                                                    type="button"
                                                    @click="color = preset"
                                                    class="relative h-11 w-11 rounded-2xl ring-1 ring-black/5 transition hover:scale-105 focus:outline-none"
                                                    :style="`background-color:${preset}`"
                                                    :aria-label="`Choisir ${preset}`"
                                                >
                                                    <span
                                                        x-show="color === preset"
                                                        class="absolute inset-0 rounded-2xl ring-2 ring-offset-2 ring-slate-900 ring-offset-white"
                                                    ></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>

                                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                                        <div class="flex items-center justify-between gap-3">
                                            <div>
                                                <p class="text-sm font-medium text-slate-700">Rendu de la couleur</p>
                                                <p class="mt-1 text-xs text-slate-500">Un contraste un peu profond donne un rendu plus premium dans l'interface.</p>
                                            </div>
                                            <div class="flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1.5">
                                                <span class="h-3 w-3 rounded-full" :style="`background-color:${color}`"></span>
                                                <span class="text-xs font-semibold text-slate-600" x-text="color"></span>
                                            </div>
                                        </div>

                                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                            <div class="rounded-2xl border border-slate-200 p-4">
                                                <p class="text-xs uppercase tracking-wide text-slate-400">Pastel</p>
                                                <div class="mt-3 h-12 rounded-xl" :style="`background-color:${color}22`"></div>
                                            </div>
                                            <div class="rounded-2xl border border-slate-200 p-4">
                                                <p class="text-xs uppercase tracking-wide text-slate-400">Accent</p>
                                                <div class="mt-3 h-12 rounded-xl" :style="`background:linear-gradient(135deg, ${color}, #0f172a)`"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @error('color')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-sm text-slate-500">
                                Les changements seront visibles immediatement sur le domaine.
                            </p>

                            <div class="flex flex-col gap-3 sm:flex-row">
                                <a
                                    href="{{ route('domains.show', $domain) }}"
                                    class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50"
                                >
                                    Annuler
                                </a>
                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center rounded-2xl px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/10 transition hover:-translate-y-0.5"
                                    :style="`background:linear-gradient(135deg, ${color}, #0f172a)`"
                                >
                                    Enregistrer les changements
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="space-y-6">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-[0_20px_60px_-45px_rgba(15,23,42,0.45)]">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Direction visuelle</p>
                        <h2 class="mt-3 text-xl font-semibold text-slate-900">Ce qu'on ameliore ici</h2>

                        <div class="mt-5 space-y-4">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-sm font-semibold text-slate-800">Hierarchie plus claire</p>
                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    Le titre, l'action principale et l'aperçu sont maintenant separes visuellement.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-sm font-semibold text-slate-800">Couleur mieux mise en scene</p>
                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    Au lieu d'un simple input couleur isole, on affiche un rendu direct dans des composants proches du produit final.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-sm font-semibold text-slate-800">Experience plus vivante</p>
                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    L'utilisateur comprend instantanement ce qu'il modifie grace a l'aperçu en direct.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-slate-900 p-6 text-slate-200 shadow-[0_20px_60px_-45px_rgba(15,23,42,0.65)]">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Suite logique</p>
                        <h2 class="mt-3 text-xl font-semibold text-white">Pour toute l'application</h2>
                        <p class="mt-3 text-sm leading-6 text-slate-300">
                            Ton application gagnerait beaucoup si on applique ce meme langage visuel au dashboard, aux cartes de domaines et a la page detaillee.
                        </p>

                        <div class="mt-5 space-y-3 text-sm text-slate-300">
                            <div class="flex items-start gap-3">
                                <span class="mt-1 h-2.5 w-2.5 rounded-full" :style="`background-color:${color}`"></span>
                                <p>Des en-tetes plus forts avec une vraie identite par ecran.</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-1 h-2.5 w-2.5 rounded-full" :style="`background-color:${color}`"></span>
                                <p>Des cartes moins plates, avec plus de rythme et une meilleure densite d'information.</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-1 h-2.5 w-2.5 rounded-full" :style="`background-color:${color}`"></span>
                                <p>Un systeme de boutons, badges et formulaires plus coherent partout.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
