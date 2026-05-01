@extends('layouts.app')

@section('title', $domain->name . ' — Life OS')

@section('content')
<div class="p-8">

    {{-- ── En-tête ─────────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3">
            <span class="h-5 w-5 rounded-full shrink-0" style="background-color: {{ $domain->color }};"></span>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $domain->name }}</h1>
                <p class="text-sm text-gray-400 mt-0.5 capitalize">
                    {{ \Carbon\Carbon::now()->locale('fr')->isoFormat('MMMM YYYY') }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('domains.edit', $domain) }}"
               class="text-sm font-medium text-gray-500 border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50 transition">
                Modifier le domaine
            </a>
            <form method="POST" action="{{ route('domains.destroy', $domain) }}"
                  onsubmit="return confirm('Supprimer ce domaine et toutes ses données ?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="text-sm font-medium text-red-400 border border-red-100 px-3 py-1.5 rounded-lg hover:bg-red-50 transition">
                    Supprimer
                </button>
            </form>
        </div>
    </div>

    {{-- ── KPIs ─────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 gap-4 mb-8">

        {{-- Score + heatmap 30 jours --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-xs text-gray-400 uppercase tracking-wide font-medium mb-3">Score du domaine</p>
            <div class="flex items-end gap-3 mb-5">
                <span class="text-5xl font-bold leading-none" style="color: {{ $scoreColor }};">{{ $scoreKpi }}</span>
                <span class="text-lg text-gray-300 pb-1">/100</span>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full self-center"
                      style="background-color: {{ $scoreColor }}18; color: {{ $scoreColor }};">
                    {{ $scoreLabel }}
                </span>
            </div>

            <p class="text-xs text-gray-400 mb-2">Activité — 30 derniers jours</p>
            <div class="flex flex-wrap gap-1">
                @foreach ($streakHistory as $day)
                <div class="w-4 h-4 rounded-sm cursor-default transition"
                     title="{{ $day['date'] }}"
                     style="background-color: {{ $day['completed'] ? $domain->color.'CC' : '#E5E7EB' }};"></div>
                @endforeach
            </div>
        </div>

        {{-- Graphique barres 7 jours --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-xs text-gray-400 uppercase tracking-wide font-medium mb-4">Complétion — 7 derniers jours</p>
            <canvas id="weeklyChart"></canvas>
        </div>

    </div>

    <script>
    window.__pendingCharts = window.__pendingCharts || [];
    (function () {
        const weekly = @json($weeklyCompletion);
        window.__pendingCharts.push({
            id:   'weeklyChart',
            type: 'bar',
            data: {
                labels:   weekly.map(d => d.jour),
                datasets: [
                    {
                        label:           'Total',
                        data:            weekly.map(d => d.total),
                        backgroundColor: '#F3F4F6',
                        borderWidth:     0,
                        borderRadius:    4,
                        order:           2,
                    },
                    {
                        label:           'Complétées',
                        data:            weekly.map(d => d.taches_completes),
                        backgroundColor: '{{ $domain->color }}BB',
                        borderColor:     '{{ $domain->color }}',
                        borderWidth:     0,
                        borderRadius:    4,
                        order:           1,
                    },
                ],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#9CA3AF' },
                        grid:  { color: '#F9FAFB' },
                    },
                    x: {
                        grid:  { display: false },
                        ticks: { color: '#9CA3AF' },
                    },
                },
            },
        });
    })();
    </script>

    {{-- ── Objectifs ────────────────────────────────────────────────── --}}
    <div class="space-y-5 mb-8">

        @forelse ($goals as $goal)
        @php
            $pct      = $goal->getProgressPercent();
            $barColor = match($goal->getColorClass()) {
                'green'  => '#1D9E75',
                'orange' => '#D85A30',
                default  => '#D4537E',
            };
        @endphp

        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden"
             x-data="{ showUpdate: false, showEdit: false }">

            {{-- En-tête objectif --}}
            <div class="px-5 py-4 flex items-center gap-3">

                {{-- Icône dossier --}}
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                     style="background-color: {{ $domain->color }}18;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                         stroke="{{ $domain->color }}" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                    </svg>
                </div>

                {{-- Titre + sous-titre --}}
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800 truncate">{{ $goal->title }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $goal->current }} / {{ $goal->target }} {{ $goal->unit }}
                    </p>
                </div>

                {{-- Badge % --}}
                <span class="text-sm font-bold px-2.5 py-1 rounded-full shrink-0"
                      style="background-color: {{ $barColor }}18; color: {{ $barColor }};">
                    {{ $pct }}%
                </span>

                {{-- Boutons action --}}
                <div class="flex items-center gap-1.5 shrink-0">
                    <button @click="showUpdate = !showUpdate; showEdit = false"
                            class="text-xs font-medium px-3 py-1.5 rounded-lg border transition"
                            style="color: {{ $domain->color }}; border-color: {{ $domain->color }}35; background-color: {{ $domain->color }}08;">
                        Mettre à jour
                    </button>
                    <button @click="showEdit = !showEdit; showUpdate = false"
                            class="text-xs font-medium px-3 py-1.5 rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 transition">
                        Modifier
                    </button>
                    <form method="POST" action="{{ route('goals.destroy', $goal) }}"
                          onsubmit="return confirm('Supprimer cet objectif et toutes ses tâches ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-xs px-2.5 py-1.5 rounded-lg border border-red-100 text-red-400 hover:bg-red-50 transition">
                            ✕
                        </button>
                    </form>
                </div>
            </div>

            {{-- Barre de progression --}}
            <div class="px-5 pb-4">
                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all"
                         style="width: {{ $pct }}%; background-color: {{ $barColor }};"></div>
                </div>
            </div>

            {{-- Formulaire : mettre à jour la valeur courante --}}
            <div x-show="showUpdate" class="border-t border-gray-50">
                <form method="POST" action="{{ route('goals.progress', $goal) }}"
                      class="px-5 py-3 flex items-center gap-3 flex-wrap">
                    @csrf
                    @method('PATCH')
                    <label class="text-xs text-gray-500 shrink-0">Valeur actuelle :</label>
                    <input type="number" name="current" step="0.01" min="0"
                           value="{{ $goal->current }}"
                           class="w-28 border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-purple-400">
                    <span class="text-xs text-gray-400">/ {{ $goal->target }} {{ $goal->unit }}</span>
                    <button type="submit"
                            class="text-xs font-semibold text-white px-3 py-1.5 rounded-lg"
                            style="background-color: {{ $domain->color }};">
                        Enregistrer
                    </button>
                    <button type="button" @click="showUpdate = false"
                            class="text-xs text-gray-400 hover:text-gray-600">Annuler</button>
                </form>
            </div>

            {{-- Formulaire : modifier le titre / cible / unité --}}
            <div x-show="showEdit" class="border-t border-gray-50">
                <form method="POST" action="{{ route('goals.update', $goal) }}"
                      class="px-5 py-3 grid grid-cols-4 gap-2 items-end">
                    @csrf
                    @method('PATCH')
                    <div class="col-span-2">
                        <label class="text-xs text-gray-500 mb-1 block">Titre</label>
                        <input type="text" name="title" value="{{ $goal->title }}" required
                               class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-purple-400">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Cible</label>
                        <input type="number" name="target" value="{{ $goal->target }}" step="0.01" min="0" required
                               class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-purple-400">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Unité</label>
                        <input type="text" name="unit" value="{{ $goal->unit }}" maxlength="50"
                               class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-purple-400">
                    </div>
                    <div class="col-span-4 flex gap-2">
                        <button type="submit"
                                class="text-xs font-semibold text-white px-3 py-1.5 rounded-lg"
                                style="background-color: {{ $domain->color }};">Enregistrer</button>
                        <button type="button" @click="showEdit = false"
                                class="text-xs text-gray-400 hover:text-gray-600">Annuler</button>
                    </div>
                </form>
            </div>

            {{-- Tâches de l'objectif --}}
            <div class="border-t border-gray-50 divide-y divide-gray-50">

                @forelse ($goal->tasks as $task)
                <div id="task-{{ $task->id }}"
                     class="scroll-mt-6 px-5 py-3 transition"
                     x-data="{
                         open: false,
                         completed: {{ $task->completed_today ? 'true' : 'false' }},
                         note: {{ Js::from($task->note ?? '') }},
                         saving: false,
                         saved: false,
                         timer: null,
                         init() {
                             if (window.location.hash === '#task-{{ $task->id }}') {
                                 this.open = true;
                                 this.$el.classList.add('bg-yellow-50', 'ring-2', 'ring-yellow-200');
                                 setTimeout(() => {
                                     this.$el.classList.remove('bg-yellow-50', 'ring-2', 'ring-yellow-200');
                                 }, 2400);
                             }
                         },
                         toggle() {
                             this.completed = !this.completed;
                             fetch('{{ route('tasks.toggle', $task) }}', {
                                 method: 'PATCH',
                                 headers: {
                                     'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                     'Accept': 'application/json',
                                 }
                             }).catch(() => { this.completed = !this.completed; });
                         },
                         saveNote() {
                             clearTimeout(this.timer);
                             this.saving = true;
                             this.saved  = false;
                             this.timer  = setTimeout(() => {
                                 fetch('{{ route('tasks.note', $task) }}', {
                                     method: 'PATCH',
                                     headers: {
                                         'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                         'Content-Type': 'application/json',
                                         'Accept': 'application/json',
                                     },
                                     body: JSON.stringify({ note: this.note })
                                 }).then(() => { this.saving = false; this.saved = true; });
                             }, 2000);
                         }
                     }">

                    {{-- Ligne principale de la tâche --}}
                    <div class="flex items-center gap-3">

                        {{-- Checkbox circulaire --}}
                        <button @click="toggle()"
                                class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition"
                                :style="completed
                                    ? 'background-color: {{ $domain->color }}; border-color: {{ $domain->color }};'
                                    : 'border-color: #D1D5DB;'"
                                :class="!completed ? 'hover:border-purple-400' : ''">
                            <svg x-show="completed" xmlns="http://www.w3.org/2000/svg"
                                 class="h-3 w-3 text-white" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>

                        {{-- Titre --}}
                        <span class="flex-1 text-sm text-gray-700 min-w-0 truncate transition"
                              :class="completed ? 'line-through text-gray-400' : ''">
                            {{ $task->title }}
                        </span>

                        {{-- Badge type / date / récurrence --}}
                        @if ($task->type === 'ponctuelle' && $task->task_date)
                            <span class="text-xs text-gray-400 shrink-0">
                                📅 {{ $task->task_date->locale('fr')->isoFormat('D MMM') }}
                            </span>
                        @elseif ($task->type === 'recurrente')
                            <span class="text-xs bg-blue-50 text-blue-400 px-2 py-0.5 rounded-full shrink-0">
                                🔄 {{ implode(', ', array_map(fn ($d) => mb_substr($d, 0, 3), $task->recurrence_days ?? [])) ?: 'tous les jours' }}
                            </span>
                        @else
                            <span class="text-xs bg-gray-50 text-gray-400 px-2 py-0.5 rounded-full shrink-0">libre</span>
                        @endif

                        {{-- Badge note (si non vide) --}}
                        @if ($task->note)
                            <span class="text-xs bg-yellow-50 text-yellow-500 px-2 py-0.5 rounded-full shrink-0">📝</span>
                        @endif

                        {{-- Chevron accordéon note --}}
                        <button @click="open = !open"
                                class="text-gray-300 hover:text-gray-500 transition shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200"
                                 :class="open ? 'rotate-180' : ''"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        {{-- Supprimer tâche --}}
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                              class="shrink-0" onsubmit="return confirm('Supprimer cette tâche ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-300 hover:text-red-400 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </form>
                    </div>

                    {{-- Zone note dépliable --}}
                    <div x-show="open" class="mt-2 ml-8">
                        <textarea x-model="note" @input="saveNote()" rows="3"
                                  placeholder="Ajouter une note…"
                                  class="w-full text-xs text-gray-600 bg-gray-50 border border-gray-100 rounded-lg px-3 py-2 resize-none focus:outline-none focus:border-purple-300 transition"></textarea>
                        <div class="h-4 mt-1 flex items-center">
                            <span x-show="saving" class="text-xs text-gray-400">Enregistrement…</span>
                            <span x-show="saved && !saving" class="text-xs text-green-500">✓ Sauvegardé</span>
                        </div>
                    </div>

                </div>
                @empty
                <div class="px-5 py-4 flex items-center gap-3 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 opacity-30" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <p class="text-sm italic">Aucune tâche pour cet objectif. Ajoutez-en une ci-dessous.</p>
                </div>
                @endforelse

                {{-- Ajouter une tâche (inline) --}}
                <div class="px-5 py-3" x-data="{ show: false, type: 'libre' }">
                    <button @click="show = !show"
                            class="text-xs font-medium text-gray-400 hover:text-purple-500 flex items-center gap-1.5 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Ajouter une tâche
                    </button>

                    <div x-show="show" class="mt-3 space-y-2">
                        <form method="POST" action="{{ route('tasks.store', $goal) }}" class="space-y-2">
                            @csrf
                            <input type="text" name="title" placeholder="Titre de la tâche" required
                                   class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-purple-400">
                            <div class="flex gap-2 flex-wrap">
                                <select name="type" x-model="type"
                                        class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-purple-400">
                                    <option value="libre">Libre</option>
                                    <option value="ponctuelle">Ponctuelle (date)</option>
                                    <option value="recurrente">Récurrente (jours)</option>
                                </select>
                                <input x-show="type === 'ponctuelle'" type="date" name="task_date"
                                       class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-purple-400">
                            </div>
                            <div x-show="type === 'recurrente'" class="flex flex-wrap gap-2">
                                @foreach (['lundi','mardi','mercredi','jeudi','vendredi','samedi','dimanche'] as $day)
                                <label class="flex items-center gap-1 text-xs text-gray-600 cursor-pointer select-none">
                                    <input type="checkbox" name="recurrence_days[]" value="{{ $day }}"
                                           class="rounded accent-purple-500">
                                    {{ ucfirst($day) }}
                                </label>
                                @endforeach
                            </div>
                            <div class="flex gap-2">
                                <button type="submit"
                                        class="text-xs font-semibold text-white px-3 py-1.5 rounded-lg"
                                        style="background-color: {{ $domain->color }};">Ajouter</button>
                                <button type="button" @click="show = false"
                                        class="text-xs text-gray-400 hover:text-gray-600">Annuler</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        @empty
        <p class="text-sm text-gray-400 italic">Aucun objectif ce mois-ci.</p>
        @endforelse

    </div>

    {{-- ── Nouvel objectif ─────────────────────────────────────────── --}}
    <div x-data="{ show: false }" class="mb-10">
        <button @click="show = !show"
                class="flex items-center gap-2 text-sm font-semibold px-4 py-2.5 rounded-xl border border-dashed transition"
                style="color: {{ $domain->color }}; border-color: {{ $domain->color }}50;">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvel objectif
        </button>

        <div x-show="show" class="mt-3 bg-white rounded-2xl border border-gray-100 p-5">
            <form method="POST" action="{{ route('goals.store', $domain) }}"
                  class="grid grid-cols-4 gap-3">
                @csrf
                <input type="hidden" name="month" value="{{ $currentMonth }}">
                <div class="col-span-2">
                    <label class="text-xs text-gray-500 mb-1 block">Titre de l'objectif</label>
                    <input type="text" name="title" required placeholder="Ex : Lire 4 livres"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
                </div>
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Cible</label>
                    <input type="number" name="target" required step="0.01" min="0" value="100"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
                </div>
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Unité</label>
                    <input type="text" name="unit" value="%" maxlength="50"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-400">
                </div>
                <div class="col-span-4 flex gap-2">
                    <button type="submit"
                            class="text-sm font-semibold text-white px-4 py-2 rounded-lg"
                            style="background-color: {{ $domain->color }};">
                        Créer l'objectif
                    </button>
                    <button type="button" @click="show = false"
                            class="text-sm text-gray-400 hover:text-gray-600">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Bloc-notes du domaine ────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5"
         x-data="{
             content: {{ Js::from($note?->content ?? '') }},
             saving: false,
             saved:  false,
             timer:  null,
             save() {
                 clearTimeout(this.timer);
                 this.saving = true;
                 this.saved  = false;
                 this.timer  = setTimeout(() => {
                     fetch('{{ route('notes.update', $domain) }}', {
                         method: 'PATCH',
                         headers: {
                             'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                             'Content-Type': 'application/json',
                             'Accept': 'application/json',
                         },
                         body: JSON.stringify({ content: this.content })
                     }).then(() => { this.saving = false; this.saved = true; });
                 }, 2000);
             }
         }">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-semibold text-gray-700">Notes générales</h2>
            <div class="h-5 flex items-center">
                <span x-show="saving" class="text-xs text-gray-400">Enregistrement…</span>
                <span x-show="saved && !saving" class="text-xs text-green-500">✓ Sauvegardé</span>
            </div>
        </div>
        <textarea x-model="content" @input="save()" rows="6"
                  placeholder="Tes notes, réflexions, idées pour ce domaine…"
                  class="w-full text-sm text-gray-600 bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 resize-none focus:outline-none focus:border-purple-300 transition"></textarea>
    </div>

</div>
@endsection
