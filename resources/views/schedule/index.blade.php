@extends('layouts.app')

@section('title', 'Emploi du temps — Life OS')

@section('content')
<div class="p-8" x-data="{
    addOpen:  false,
    editSlot: null,
    editUrl:  '',
}">

    {{-- ── Flash ─────────────────────────────────────────────────── --}}
    @if (session('success'))
    <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-100 rounded-xl px-4 py-2.5">
        ✓ {{ session('success') }}
    </div>
    @endif

    {{-- ── En-tête ─────────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Emploi du temps</h1>
            <p class="text-sm text-gray-400 mt-0.5 capitalize">
                {{ $today->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </p>
        </div>
        <button @click="addOpen = !addOpen"
                class="flex items-center gap-2 text-sm font-semibold text-white px-4 py-2 rounded-xl transition"
                style="background-color: #534AB7;">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Ajouter un créneau
        </button>
    </div>

    {{-- ── Filtres ─────────────────────────────────────────────────── --}}
    <div class="flex items-center gap-1 mb-6 bg-white border border-gray-100 rounded-xl p-1 w-fit">
        @foreach (['all' => 'Tous', 'weekday' => 'Semaine', 'weekend' => 'Week-end'] as $key => $label)
        <a href="{{ route('schedule.index', ['filter' => $key]) }}"
           class="px-4 py-1.5 rounded-lg text-sm font-medium transition"
           style="{{ $filter === $key ? 'background-color: #534AB7; color: white;' : 'color: #6B7280;' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- ── Formulaire d'ajout (dépliable) ─────────────────────────── --}}
    <div x-show="addOpen" class="mb-6 bg-white border border-gray-100 rounded-2xl p-5">
        <h2 class="text-sm font-semibold text-gray-700 mb-4">Nouveau créneau fixe</h2>
        <form method="POST" action="{{ route('schedule.store') }}" class="grid grid-cols-6 gap-3">
            @csrf

            {{-- Titre --}}
            <div class="col-span-3">
                <label class="text-xs text-gray-500 mb-1 block">Titre <span class="text-red-400">*</span></label>
                <input type="text" name="title" required maxlength="200"
                       value="{{ old('title') }}"
                       placeholder="Ex : Sport matinal"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400 @error('title') border-red-300 @enderror">
                @error('title')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Domaine --}}
            <div class="col-span-3">
                <label class="text-xs text-gray-500 mb-1 block">Domaine <span class="text-red-400">*</span></label>
                <select name="domain_id" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400 @error('domain_id') border-red-300 @enderror">
                    <option value="">— Sélectionner —</option>
                    @foreach ($domains as $domain)
                    <option value="{{ $domain->id }}" {{ old('domain_id') == $domain->id ? 'selected' : '' }}>
                        {{ $domain->name }}
                    </option>
                    @endforeach
                </select>
                @error('domain_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Heure de début --}}
            <div class="col-span-2">
                <label class="text-xs text-gray-500 mb-1 block">Heure de début <span class="text-red-400">*</span></label>
                <input type="time" name="start_time" required
                       value="{{ old('start_time') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400 @error('start_time') border-red-300 @enderror">
                @error('start_time')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Durée --}}
            <div class="col-span-2">
                <label class="text-xs text-gray-500 mb-1 block">Durée (minutes) <span class="text-red-400">*</span></label>
                <input type="number" name="duration_minutes" required min="5" max="480"
                       value="{{ old('duration_minutes', 30) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400 @error('duration_minutes') border-red-300 @enderror">
                @error('duration_minutes')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Type de jour --}}
            <div class="col-span-2">
                <label class="text-xs text-gray-500 mb-1 block">Type de jour <span class="text-red-400">*</span></label>
                <select name="day_type" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
                    <option value="all"     {{ old('day_type') === 'all'     ? 'selected' : '' }}>Tous les jours</option>
                    <option value="weekday" {{ old('day_type') === 'weekday' ? 'selected' : '' }}>Semaine</option>
                    <option value="weekend" {{ old('day_type') === 'weekend' ? 'selected' : '' }}>Week-end</option>
                </select>
            </div>

            {{-- Description --}}
            <div class="col-span-6">
                <label class="text-xs text-gray-500 mb-1 block">Description (optionnel)</label>
                <input type="text" name="description"
                       value="{{ old('description') }}"
                       placeholder="Détails supplémentaires…"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
            </div>

            {{-- Actions --}}
            <div class="col-span-6 flex gap-2">
                <button type="submit"
                        class="text-sm font-semibold text-white px-4 py-2 rounded-lg"
                        style="background-color: #534AB7;">
                    Ajouter le créneau
                </button>
                <button type="button" @click="addOpen = false"
                        class="text-sm text-gray-400 hover:text-gray-600 px-3 py-2">
                    Annuler
                </button>
            </div>
        </form>
    </div>

    {{-- ── Timeline ─────────────────────────────────────────────────── --}}
    @if ($slots->isEmpty())
        <div class="text-center py-16 text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-3 opacity-30" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-sm font-medium">Aucun créneau pour ce filtre.</p>
            <p class="text-xs mt-1">Ajoutez votre premier créneau avec le bouton ci-dessus.</p>
        </div>
    @else
    <div class="space-y-2">
        @foreach ($slots as $item)
        @php
            $endTime = $item->start_time
                ? \Carbon\Carbon::createFromFormat('H:i:s', $item->start_time)
                    ->addMinutes($item->duration)
                    ->format('H:i')
                : null;

            $timeStart = $item->start_time
                ? \Carbon\Carbon::createFromFormat('H:i:s', $item->start_time)->format('H:i')
                : null;

            $typeBg = match($item->type_label) {
                'créneau'    => ['bg' => '#EEF0FF', 'color' => '#534AB7'],
                'ponctuelle' => ['bg' => '#FEF3E2', 'color' => '#C45B00'],
                default      => ['bg' => '#EDFAF4', 'color' => '#1D9E75'],
            };

            $dayTypeLabel = match($item->day_type) {
                'weekday' => 'Semaine',
                'weekend' => 'Week-end',
                'all'     => 'Tous les jours',
                default   => null,
            };
        @endphp

        <div class="bg-white rounded-xl border border-gray-100 flex items-stretch overflow-hidden hover:shadow-sm transition">

            {{-- Barre couleur domaine --}}
            <div class="w-1 shrink-0" style="background-color: {{ $item->domain_color }};"></div>

            <div class="flex-1 flex items-center gap-4 px-4 py-3 min-w-0">

                {{-- Heure --}}
                <div class="w-24 shrink-0 text-center">
                    @if ($timeStart)
                        <p class="text-sm font-semibold text-gray-700">{{ $timeStart }}</p>
                        <p class="text-xs text-gray-400">→ {{ $endTime }}</p>
                    @else
                        <p class="text-sm text-gray-300">—</p>
                    @endif
                </div>

                {{-- Titre + description --}}
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800 truncate">{{ $item->title }}</p>
                    @if ($item->description)
                        <p class="text-xs text-gray-400 truncate mt-0.5">{{ $item->description }}</p>
                    @endif
                </div>

                {{-- Badge domaine --}}
                <span class="text-xs font-medium px-2.5 py-1 rounded-full shrink-0"
                      style="background-color: {{ $item->domain_color }}18; color: {{ $item->domain_color }};">
                    {{ $item->domain_name }}
                </span>

                {{-- Badge type --}}
                <span class="text-xs font-medium px-2.5 py-1 rounded-full shrink-0"
                      style="background-color: {{ $typeBg['bg'] }}; color: {{ $typeBg['color'] }};">
                    {{ $item->type_label }}
                </span>

                {{-- Durée ou badge jour --}}
                @if ($item->duration)
                    <span class="text-xs text-gray-400 shrink-0">{{ $item->duration }} min</span>
                @endif

                @if ($dayTypeLabel)
                    <span class="text-xs text-gray-300 shrink-0">{{ $dayTypeLabel }}</span>
                @endif

                {{-- Actions (uniquement pour les créneaux fixes) --}}
                @if ($item->is_slot)
                <div class="flex items-center gap-1.5 shrink-0">
                    <button
                        @click="
                            editSlot = {
                                id:               {{ $item->model->id }},
                                title:            {{ Js::from($item->title) }},
                                start_time:       '{{ substr($item->start_time, 0, 5) }}',
                                duration_minutes: {{ $item->duration }},
                                description:      {{ Js::from($item->description ?? '') }},
                                domain_id:        {{ $item->model->domain_id }},
                                day_type:         '{{ $item->model->day_type }}',
                            };
                            editUrl = '{{ route('schedule.update', $item->model->id) }}';
                        "
                        class="text-xs text-gray-400 hover:text-purple-600 border border-gray-200 hover:border-purple-300 px-2.5 py-1 rounded-lg transition">
                        Modifier
                    </button>
                    <form method="POST" action="{{ route('schedule.destroy', $item->model->id) }}"
                          onsubmit="return confirm('Supprimer ce créneau ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-xs text-gray-400 hover:text-red-500 border border-gray-200 hover:border-red-200 px-2.5 py-1 rounded-lg transition">
                            ✕
                        </button>
                    </form>
                </div>
                @endif

            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- ── Modal d'édition ─────────────────────────────────────────── --}}
    <div x-show="editSlot !== null"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/40"
         @click.self="editSlot = null">

        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 p-6"
             @click.stop>

            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base font-semibold text-gray-800">Modifier le créneau</h3>
                <button @click="editSlot = null" class="text-gray-400 hover:text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form method="POST" :action="editUrl" class="grid grid-cols-2 gap-3">
                @csrf
                @method('PATCH')

                <div class="col-span-2">
                    <label class="text-xs text-gray-500 mb-1 block">Titre</label>
                    <input type="text" name="title" :value="editSlot?.title" required maxlength="200"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
                </div>

                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Heure de début</label>
                    <input type="time" name="start_time" :value="editSlot?.start_time" required
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
                </div>

                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Durée (minutes)</label>
                    <input type="number" name="duration_minutes" :value="editSlot?.duration_minutes"
                           required min="5" max="480"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
                </div>

                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Domaine</label>
                    <select name="domain_id" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
                        @foreach ($domains as $domain)
                        <option value="{{ $domain->id }}"
                                :selected="editSlot?.domain_id === {{ $domain->id }}">
                            {{ $domain->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Type de jour</label>
                    <select name="day_type" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
                        <option value="all"     :selected="editSlot?.day_type === 'all'">Tous les jours</option>
                        <option value="weekday" :selected="editSlot?.day_type === 'weekday'">Semaine</option>
                        <option value="weekend" :selected="editSlot?.day_type === 'weekend'">Week-end</option>
                    </select>
                </div>

                <div class="col-span-2">
                    <label class="text-xs text-gray-500 mb-1 block">Description (optionnel)</label>
                    <input type="text" name="description" :value="editSlot?.description"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
                </div>

                <div class="col-span-2 flex gap-2 pt-1">
                    <button type="submit"
                            class="text-sm font-semibold text-white px-4 py-2 rounded-lg flex-1"
                            style="background-color: #534AB7;">
                        Enregistrer
                    </button>
                    <button type="button" @click="editSlot = null"
                            class="text-sm text-gray-500 border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-50">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
