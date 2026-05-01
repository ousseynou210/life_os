<?php

namespace App\Services;

use App\Contracts\StreakServiceInterface;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class StreakService implements StreakServiceInterface
{
    public function syncDailyState(User $user, Collection $allUserTasks, ?Carbon $today = null): void
    {
        $today ??= Carbon::today();

        if ($user->last_visit && ! $user->last_visit->isSameDay($today)) {
            $yesterday = $today->copy()->subDay();

            if ($user->last_visit->isSameDay($yesterday)) {
                $recurringYesterday = $allUserTasks
                    ->where('type', 'recurrente')
                    ->filter(fn ($task) => $task->isScheduledForDay($yesterday));

                $allDone = $recurringYesterday->isNotEmpty()
                    && $recurringYesterday->every(fn ($task) => $task->last_completed_at?->isSameDay($yesterday));

                $user->streak = $allDone ? $user->streak + 1 : 0;
            } else {
                $user->streak = 0;
            }

            Task::where('user_id', $user->id)
                ->where('completed_today', true)
                ->update(['completed_today' => false]);

            $allUserTasks->where('completed_today', true)->each(function ($task) {
                $task->completed_today = false;
            });
        }

        if (! $user->last_visit || ! $user->last_visit->isSameDay($today)) {
            $user->last_visit = $today;
            $user->save();
        }
    }
}
