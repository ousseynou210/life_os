<?php

namespace App\Services;

use App\Contracts\DashboardMetricsServiceInterface;
use App\Contracts\StreakServiceInterface;
use App\Models\Domain;
use App\Models\ScheduleSlot;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class DashboardMetricsService implements DashboardMetricsServiceInterface
{
    public function __construct(
        private readonly StreakServiceInterface $streakService,
    ) {
    }

    public function buildForUser(User $user, ?Carbon $today = null): array
    {
        $today ??= Carbon::today();

        $allUserTasks = Task::with('goal.domain')
            ->where('user_id', $user->id)
            ->get();

        $this->streakService->syncDailyState($user, $allUserTasks, $today);

        $domains = Domain::with([
            'goals' => fn ($query) => $query
                ->where('month', $today->format('Y-m'))
                ->with('tasks'),
        ])
            ->where('user_id', $user->id)
            ->orderBy('order_index')
            ->get();

        $tasksTodayList = $allUserTasks->filter(fn ($task) => $task->isForDate($today))->values();

        $tasksToday = [
            'total' => $tasksTodayList->count(),
            'completed' => $tasksTodayList->where('completed_today', true)->count(),
            'list' => $tasksTodayList,
        ];

        $globalScore = $domains->isNotEmpty()
            ? round($domains->average(fn ($domain) => $domain->getMonthScore()), 1)
            : 0;

        $scheduleToday = ScheduleSlot::with('domain')
            ->where('user_id', $user->id)
            ->whereIn('day_type', ['all', $today->isWeekend() ? 'weekend' : 'weekday'])
            ->orderBy('start_time')
            ->get();

        $domains->each(function ($domain) use ($today) {
            $domainTasks = $domain->goals
                ->flatMap->tasks
                ->filter(fn ($task) => $task->isForDate($today));

            $domain->todayTotal = $domainTasks->count();
            $domain->todayCompleted = $domainTasks->where('completed_today', true)->count();
            $domain->currentGoal = $domain->goals->first();
        });

        $radarData = $domains->map(fn ($domain) => [
            'name' => $domain->name,
            'score' => $domain->getMonthScore(),
            'color' => $domain->color,
        ]);

        return [
            'domains' => $domains,
            'tasksToday' => $tasksToday,
            'globalScore' => $globalScore,
            'scheduleToday' => $scheduleToday,
            'radarData' => $radarData,
            'activityHistory' => $this->buildActivityHistory($allUserTasks, $today),
            'streak' => $user->streak,
        ];
    }

    private function buildActivityHistory($allUserTasks, Carbon $today)
    {
        $activityHistory = collect();

        for ($i = 29; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $count = $i === 0
                ? $allUserTasks->where('completed_today', true)->count()
                : $allUserTasks->filter(
                    fn ($task) => $task->last_completed_at && $task->last_completed_at->isSameDay($date)
                )->count();

            $activityHistory->push([
                'date' => $date->format('d/m'),
                'count' => $count,
            ]);
        }

        return $activityHistory;
    }
}
