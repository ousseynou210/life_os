<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskNoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    // ── Domaines ────────────────────────────────────────────────────
    Route::resource('domains', DomainController::class);

    // ── Objectifs ───────────────────────────────────────────────────
    Route::post('/domains/{domain}/goals', [GoalController::class, 'store'])->name('goals.store');
    Route::patch('/goals/{goal}',          [GoalController::class, 'update'])->name('goals.update');
    Route::patch('/goals/{goal}/progress', [GoalController::class, 'progress'])->name('goals.progress');
    Route::delete('/goals/{goal}',         [GoalController::class, 'destroy'])->name('goals.destroy');

    // ── Tâches ──────────────────────────────────────────────────────
    Route::post('/goals/{goal}/tasks',    [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}',         [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{task}/toggle',  [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::delete('/tasks/{task}',        [TaskController::class, 'destroy'])->name('tasks.destroy');

    // ── Notes de tâche ──────────────────────────────────────────────
    Route::patch('/tasks/{task}/note', [TaskNoteController::class, 'save'])->name('tasks.note');

    // ── Notes de domaine ────────────────────────────────────────────
    Route::patch('/notes/{domain}', [NoteController::class, 'save'])->name('notes.update');

    // ── Emploi du temps ─────────────────────────────────────────────
    Route::get('/schedule',                   [ScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/schedule',                  [ScheduleController::class, 'store'])->name('schedule.store');
    Route::patch('/schedule/{scheduleSlot}',  [ScheduleController::class, 'update'])->name('schedule.update');
    Route::delete('/schedule/{scheduleSlot}', [ScheduleController::class, 'destroy'])->name('schedule.destroy');

    // ── Paramètres ──────────────────────────────────────────────────
    Route::get('/settings',                      [SettingsController::class, 'index'])->name('settings.index');
    Route::patch('/settings/account',            [SettingsController::class, 'updateAccount'])->name('settings.account');
    Route::patch('/settings/password',           [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::patch('/settings/streak/reset',       [SettingsController::class, 'resetStreak'])->name('settings.streak.reset');
    Route::patch('/settings/tasks/reset-today',  [SettingsController::class, 'resetTasksToday'])->name('settings.tasks.reset');

    // ── Profil (legacy — garde la compatibilité Breeze) ──────────────
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
