<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Domain extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'color',
        'order_index',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function goals(): HasMany
    {
        return $this->hasMany(Goal::class);
    }

    public function scheduleSlots(): HasMany
    {
        return $this->hasMany(ScheduleSlot::class);
    }

    public function note(): HasOne
    {
        return $this->hasOne(Note::class);
    }

    public function tasks(): HasManyThrough
    {
        return $this->hasManyThrough(Task::class, Goal::class);
    }

    public function getTodayCompletionRate(): float
    {
        $tasks = $this->recurrentTasks();

        if ($tasks->isEmpty()) {
            return 0.0;
        }

        $completed = $tasks->where('completed_today', true)->count();

        return round(($completed / $tasks->count()) * 100, 1);
    }

    public function getMonthScore(): float
    {
        $month = now()->format('Y-m');
        $tasks = $this->recurrentTasks();
        $goals = $this->monthlyGoals($month);

        $taskScore = $tasks->isEmpty()
            ? 0
            : ($tasks->where('completed_today', true)->count() / $tasks->count()) * 50;

        $goalScore = $goals->isEmpty()
            ? 0
            : ($goals->sum(fn ($goal) => min($goal->getProgressPercent(), 100)) / ($goals->count() * 100)) * 50;

        return round($taskScore + $goalScore, 1);
    }

    private function monthlyGoals(string $month)
    {
        if ($this->relationLoaded('goals')) {
            return $this->goals->where('month', $month)->values();
        }

        return $this->goals()->where('month', $month)->get();
    }

    private function recurrentTasks()
    {
        if ($this->relationLoaded('goals') && $this->goals->every(fn ($goal) => $goal->relationLoaded('tasks'))) {
            return $this->goals
                ->flatMap->tasks
                ->where('type', 'recurrente')
                ->values();
        }

        return $this->tasks()->where('type', 'recurrente')->get();
    }
}
