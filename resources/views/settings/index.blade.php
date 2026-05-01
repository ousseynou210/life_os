@extends('layouts.app')

@section('title', 'Paramètres — Life OS')

@section('content')
<div class="p-8 max-w-3xl"
     x-data="{
         deleteDialog: null,
         editDomain:   null,
     }">

    {{-- ── Flash messages ──────────────────────────────────────────── --}}
    @if (session('success'))
    <div class="mb-6 flex items-center gap-2 text-sm text-green-700 bg-green-50 border border-green-100 rounded-xl px-4 py-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    @if (session('success_password'))
    <div class="mb-6 flex items-center gap-2 text-sm text-green-700 bg-green-50 border border-green-100 rounded-xl px-4 py-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success_password') }}
    </div>
    @endif

    <h1 class="text-2xl font-bold text-gray-800 mb-8">Paramètres</h1>

    {{-- ════════════════════════════════════════════════════════════════
         1. GESTION DES DOMAINES
    ════════════════════════════════════════════════════════════════ --}}
    <section class="mb-10">
        <h2 class="text-base font-semibold text-gray-700 mb-4">Gestion des domaines</h2>

        {{-- Liste des domaines --}}
        <div class="bg-white rounded-2xl border border-gray-100 divide-y divide-gray-50 mb-4">

            @forelse ($domains as $domain)
            <div class="px-5 py-4">

                {{-- Ligne principale --}}
                <div class="flex items-center gap-3">
                    <span class="h-3 w-3 rounded-full shrink-0" style="background-color: {{ $domain->color }};"></span>
                    <div class="flex-1 min-w-0">
                        <span class="font-semibold text-gray-800 text-sm">{{ $domain->name }}</span>
                        <span class="text-xs text-gray-400 ml-2">
                            {{ $domain->goals_count }} objectif(s) ·
                            {{ $domain->tasks_count }} tâche(s) ·
                            {{ $domain->schedule_slots_count }} créneau(x)
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        {{-- Modifier --}}
                        <button
                            @click="editDomain = editDomain?.id === {{ $domain->id }} ? null : {
                                id:    {{ $domain->id }},
                                name:  {{ Js::from($domain->name) }},
                                color: '{{ $domain->color }}',
                                url:   '{{ route('domains.update', $domain) }}',
                            }"
                            class="text-xs font-medium text-gray-500 border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50 transition">
                            Modifier
                        </button>

                        {{-- Supprimer --}}
                        <button
                            @click="deleteDialog = {
                                id:    {{ $domain->id }},
                                name:  {{ Js::from($domain->name) }},
                                goals: {{ $domain->goals_count }},
                                tasks: {{ $domain->tasks_count }},
                                slots: {{ $domain->schedule_slots_count }},
                                url:   '{{ route('domains.destroy', $domain) }}',
                            }"
                            class="text-xs font-medium text-red-400 border border-red-100 px-3 py-1.5 rounded-lg hover:bg-red-50 transition">
                            Supprimer
                        </button>
                    </div>
                </div>

                {{-- Formulaire d'édition inline --}}
                <div x-show="editDomain?.id === {{ $domain->id }}" class="mt-3 ml-6">
                    <form method="POST" :action="editDomain?.url"
                          class="flex items-end gap-3 flex-wrap">
                        @csrf
                        @method('PATCH')
                        <div class="flex-1 min-w-32">
                            <label class="text-xs text-gray-500 mb-1 block">Nom</label>
                            <input type="text" name="name"
                                   :value="editDomain?.name"
                                   required maxlength="100"
                                   class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-purple-400">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 mb-1 block">Couleur</label>
                            <input type="color" name="color"
                                   :value="editDomain?.color"
                                   class="h-9 w-16 border border-gray-200 rounded-lg cursor-pointer p-0.5">
                        </div>
                        <div class="flex gap-2">
                            <button type="submit"
                                    class="text-xs font-semibold text-white px-3 py-1.5 rounded-lg"
                                    style="background-color: #534AB7;">
                                Enregistrer
                            </button>
                            <button type="button" @click="editDomain = null"
                                    class="text-xs text-gray-400 hover:text-gray-600">
                                Annuler
                            </button>
                        </div>
                    </form>
                </div>

            </div>
            @empty
            <div class="px-5 py-8 text-center text-sm text-gray-400 italic">
                Aucun domaine créé pour l'instant.
            </div>
            @endforelse

        </div>

        {{-- Créer un domaine --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5" x-data="{ open: false }">
            <button @click="open = !open"
                    class="flex items-center gap-2 text-sm font-semibold text-gray-600 hover:text-purple-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Créer un nouveau domaine
            </button>

            <div x-show="open" class="mt-4">
                <form method="POST" action="{{ route('domains.store') }}"
                      class="flex items-end gap-3 flex-wrap">
                    @csrf
                    <div class="flex-1 min-w-40">
                        <label class="text-xs text-gray-500 mb-1 block">Nom <span class="text-red-400">*</span></label>
                        <input type="text" name="name" required maxlength="100"
                               value="{{ old('name') }}"
                               placeholder="Ex : Santé & Sport"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400 @error('name') border-red-300 @enderror">
                        @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Couleur <span class="text-red-400">*</span></label>
                        <input type="color" name="color" value="{{ old('color', '#534AB7') }}"
                               class="h-10 w-16 border border-gray-200 rounded-lg cursor-pointer p-0.5">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit"
                                class="text-sm font-semibold text-white px-4 py-2 rounded-lg"
                                style="background-color: #534AB7;">
                            Créer
                        </button>
                        <button type="button" @click="open = false"
                                class="text-sm text-gray-400 hover:text-gray-600">
                            Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- ════════════════════════════════════════════════════════════════
         2. INFORMATIONS DU COMPTE
    ════════════════════════════════════════════════════════════════ --}}
    <section class="mb-10">
        <h2 class="text-base font-semibold text-gray-700 mb-4">Informations du compte</h2>

        <div class="bg-white rounded-2xl border border-gray-100 p-6 space-y-6">

            {{-- Nom + Email --}}
            <form method="POST" action="{{ route('settings.account') }}">
                @csrf
                @method('PATCH')
                <h3 class="text-sm font-semibold text-gray-600 mb-4">Identité</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Nom</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400 @error('name') border-red-300 @enderror">
                        @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Adresse email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400 @error('email') border-red-300 @enderror">
                        @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit"
                            class="text-sm font-semibold text-white px-4 py-2 rounded-lg"
                            style="background-color: #534AB7;">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>

            <div class="border-t border-gray-50"></div>

            {{-- Mot de passe --}}
            <form method="POST" action="{{ route('settings.password') }}">
                @csrf
                @method('PATCH')
                <h3 class="text-sm font-semibold text-gray-600 mb-4">Changer le mot de passe</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Mot de passe actuel</label>
                        <input type="password" name="current_password" required autocomplete="current-password"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400 @error('current_password') border-red-300 @enderror">
                        @error('current_password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs text-gray-500 mb-1 block">Nouveau mot de passe</label>
                            <input type="password" name="password" required autocomplete="new-password"
                                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400 @error('password') border-red-300 @enderror">
                            @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 mb-1 block">Confirmer</label>
                            <input type="password" name="password_confirmation" required autocomplete="new-password"
                                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit"
                            class="text-sm font-semibold text-white px-4 py-2 rounded-lg"
                            style="background-color: #534AB7;">
                        Mettre à jour le mot de passe
                    </button>
                </div>
            </form>

        </div>
    </section>

    {{-- ════════════════════════════════════════════════════════════════
         3. STREAK
    ════════════════════════════════════════════════════════════════ --}}
    <section class="mb-10">
        <h2 class="text-base font-semibold text-gray-700 mb-4">Streak</h2>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-3xl">🔥</span>
                <div>
                    <p class="text-sm font-semibold text-gray-800">Streak actuel</p>
                    <p class="text-2xl font-bold text-orange-500">{{ $user->streak }}
                        <span class="text-sm font-normal text-gray-400">jour(s) de suite</span>
                    </p>
                </div>
            </div>
            <form method="POST" action="{{ route('settings.streak.reset') }}"
                  onsubmit="return confirm('Réinitialiser le streak à 0 ? Cette action est irréversible.')">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="text-sm font-medium text-red-400 border border-red-100 px-4 py-2 rounded-lg hover:bg-red-50 transition">
                    Réinitialiser à 0
                </button>
            </form>
        </div>
    </section>

    {{-- ════════════════════════════════════════════════════════════════
         4. DONNÉES
    ════════════════════════════════════════════════════════════════ --}}
    <section class="mb-10">
        <h2 class="text-base font-semibold text-gray-700 mb-4">Données</h2>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-800">Réinitialiser les tâches du jour</p>
                <p class="text-xs text-gray-400 mt-0.5">
                    Remet toutes les tâches à "non complétées" (<code>completed_today = false</code>).
                </p>
            </div>
            <form method="POST" action="{{ route('settings.tasks.reset') }}"
                  onsubmit="return confirm('Remettre toutes les tâches du jour à non-complétées ?')">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="text-sm font-medium text-orange-500 border border-orange-100 px-4 py-2 rounded-lg hover:bg-orange-50 transition">
                    Réinitialiser
                </button>
            </form>
        </div>
    </section>

    {{-- ════════════════════════════════════════════════════════════
         MODAL DE CONFIRMATION DE SUPPRESSION D'UN DOMAINE
    ════════════════════════════════════════════════════════════ --}}
    <div x-show="deleteDialog !== null"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/40"
         @click.self="deleteDialog = null">

        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 p-6" @click.stop>

            <div class="flex items-start gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-800">
                        Supprimer <span x-text="deleteDialog?.name" class="text-red-500"></span> ?
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Ce domaine contient
                        <strong x-text="deleteDialog?.goals"></strong> objectif(s),
                        <strong x-text="deleteDialog?.tasks"></strong> tâche(s) et
                        <strong x-text="deleteDialog?.slots"></strong> créneau(x).
                        <br><span class="text-red-500 font-medium">Tout sera supprimé définitivement.</span>
                    </p>
                </div>
            </div>

            <form method="POST" :action="deleteDialog?.url" class="flex gap-2 justify-end">
                @csrf
                @method('DELETE')
                <button type="button" @click="deleteDialog = null"
                        class="text-sm text-gray-500 border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-50">
                    Annuler
                </button>
                <button type="submit"
                        class="text-sm font-semibold text-white bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg transition">
                    Supprimer définitivement
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
