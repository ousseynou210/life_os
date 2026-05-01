@extends('layouts.app')

@section('title', 'Dashboard - Life OS')

@section('content')
@php
    $remainingTasks = $tasksToday['list']->where('completed_today', false)->count();
@endphp

<div class="mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-6 lg:px-8">
    <section class="flex min-h-[calc(100vh-3rem)] flex-1 flex-col overflow-hidden rounded-xl border border-emerald-200 bg-white/90 shadow-sm shadow-emerald-950/5 backdrop-blur">
        <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-emerald-600">Aujourd'hui</p>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-slate-950">Taches a faire par domaine</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Les actions restantes aujourd'hui, rangees par espace de vie.
                </p>
            </div>

            <div class="flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2">
                <span class="text-xl font-semibold leading-none text-emerald-700">{{ $remainingTasks }}</span>
                <span class="text-sm font-medium text-emerald-700">restante(s)</span>
            </div>
        </div>

        <div class="grid flex-1 auto-rows-fr gap-4 bg-slate-50/45 p-4 lg:grid-cols-2">
            @forelse ($domains as $domain)
                @php
                    $domainTasksToDo = $tasksToday['list']
                        ->filter(fn ($task) => ! $task->completed_today && $task->goal?->domain_id === $domain->id)
                        ->values();
                @endphp

                <article class="flex min-h-[220px] flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300 hover:shadow-md">
                    <div class="flex items-center justify-between gap-3 border-b px-4 py-4"
                         style="border-color: {{ $domain->color }}30; background: linear-gradient(135deg, {{ $domain->color }}14, rgba(255,255,255,0.88));">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="h-3.5 w-3.5 shrink-0 rounded-full ring-4 ring-white shadow-sm"
                                  style="background-color: {{ $domain->color }};"></span>
                            <div class="min-w-0">
                                <h2 class="truncate text-base font-semibold text-slate-950">{{ $domain->name }}</h2>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $domainTasksToDo->count() }} tache(s) restante(s)
                                </p>
                            </div>
                        </div>

                        <span class="shrink-0 rounded-md px-2.5 py-1 text-sm font-semibold"
                              style="background-color: {{ $domain->color }}16; color: {{ $domain->color }};">
                            {{ $domainTasksToDo->count() }}
                        </span>
                    </div>

                    <div class="flex-1 space-y-2 p-4">
                        @if ($domainTasksToDo->isEmpty())
                            <div class="flex min-h-28 items-center rounded-lg border border-dashed border-slate-200 bg-slate-50/80 px-4 py-4 text-sm text-slate-500">
                                Rien a faire aujourd'hui dans ce domaine.
                            </div>
                        @else
                            @foreach ($domainTasksToDo as $task)
                                <a href="{{ route('domains.show', $domain) }}#task-{{ $task->id }}"
                                   class="group flex items-start gap-3 rounded-lg border border-slate-200 bg-white px-4 py-3 shadow-sm transition hover:-translate-y-0.5 hover:border-slate-300 hover:bg-slate-50 hover:shadow-md">
                                    <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full"
                                          style="background-color: {{ $domain->color }};"></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-slate-800 group-hover:text-slate-950">
                                            {{ $task->title }}
                                        </p>
                                        <p class="mt-1 truncate text-sm text-slate-500">
                                            {{ $task->goal?->title ?? 'Sans objectif' }}
                                        </p>
                                    </div>
                                    <span class="shrink-0 rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-500">
                                        {{ $task->type }}
                                    </span>
                                </a>
                            @endforeach
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white/80 px-5 py-12 text-center text-sm text-slate-500 lg:col-span-2">
                    Aucun domaine pour le moment.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
