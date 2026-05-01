<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'goal_id',
        'title',
        'type',
        'task_date',
        'recurrence_days',
        'completed_today',
        'last_completed_at',
        'streak',
        'note',
    ];

    protected $casts = [
        'recurrence_days'   => 'array',
        'completed_today'   => 'boolean',
        'task_date'         => 'date',
        'last_completed_at' => 'date',
    ];

    private const DAY_MAP = [
        'Monday'    => 'lundi',
        'Tuesday'   => 'mardi',
        'Wednesday' => 'mercredi',
        'Thursday'  => 'jeudi',
        'Friday'    => 'vendredi',
        'Saturday'  => 'samedi',
        'Sunday'    => 'dimanche',
    ];

    public function goal(): BelongsTo
    {
        return $this->belongsTo(Goal::class);
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class, 'domain_id', 'id')
            ->through('goal');
    }

    public function isForToday(): bool
    {
        return $this->isForDate(Carbon::today());
    }

    public function isForDate(Carbon $date): bool
    {
        return match ($this->type) {
            'ponctuelle' => $this->task_date && $this->task_date->isSameDay($date),
            'recurrente' => $this->isScheduledForDay($date),
            'libre' => true,
            default => false,
        };
    }

    public function isScheduledForDay(Carbon $date): bool
    {
        if (empty($this->recurrence_days)) {
            return true;
        }

        $dayFr = self::frenchDayFor($date);

        return $dayFr && in_array($dayFr, $this->recurrence_days, true);
    }

    public static function frenchDayFor(Carbon $date): ?string
    {
        return self::DAY_MAP[$date->format('l')] ?? null;
    }
}
