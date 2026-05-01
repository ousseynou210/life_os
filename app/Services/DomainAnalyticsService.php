<?php

namespace App\Services;

use App\Contracts\DomainAnalyticsServiceInterface;
use App\Models\Domain;
use App\Models\Task;
use Carbon\Carbon;

class DomainAnalyticsService implements DomainAnalyticsServiceInterface
{
    public function buildShowData(Domain $domain, ?Carbon $today = null): array
    {
        $today ??= Carbon::today();
        $currentMonth = $today->format('Y-m');

        $domain->load([
            'goals' => fn ($query) => $query
                ->where('month', $currentMonth)
                ->with('tasks'),
            'tasks',
            'note',
        ]);

        $scoreKpi = $domain->getMonthScore();

        return [
            'domain' => $domain,
            'goals' => $domain->goals,
            'note' => $domain->note,
            'currentMonth' => $currentMonth,
            'scoreKpi' => $scoreKpi,
            'scoreColor' => $this->resolveScoreColor($scoreKpi),
            'scoreLabel' => $this->resolveScoreLabel($scoreKpi),
            'weeklyCompletion' => $this->buildWeeklyCompletion($domain->tasks, $today),
            'streakHistory' => $this->buildStreakHistory($domain->tasks, $today),
        ];
    }

    private function buildWeeklyCompletion($tasks, Carbon $today)
    {
        $dayFrShort = [
            'lundi' => 'Lun',
            'mardi' => 'Mar',
            'mercredi' => 'Mer',
            'jeudi' => 'Jeu',
            'vendredi' => 'Ven',
            'samedi' => 'Sam',
            'dimanche' => 'Dim',
        ];

        $weeklyCompletion = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $dayFr = Task::frenchDayFor($date);
            $total = $tasks->filter(fn ($task) => $task->isForDate($date))->count();
            $completed = $i === 0
                ? $tasks->filter(fn ($task) => $task->isForDate($date) && $task->completed_today)->count()
                : $tasks->filter(
                    fn ($task) => $task->last_completed_at && $task->last_completed_at->isSameDay($date)
                )->count();

            $weeklyCompletion->push([
                'jour' => $dayFrShort[$dayFr] ?? $date->format('D'),
                'taches_completes' => $completed,
                'total' => max($total, $completed),
            ]);
        }

        return $weeklyCompletion;
    }

    private function buildStreakHistory($tasks, Carbon $today)
    {
        $streakHistory = collect();

        for ($i = 29; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $completed = $i === 0
                ? $tasks->filter(fn ($task) => $task->isForDate($date) && $task->completed_today)->isNotEmpty()
                : $tasks->filter(
                    fn ($task) => $task->last_completed_at && $task->last_completed_at->isSameDay($date)
                )->isNotEmpty();

            $streakHistory->push([
                'date' => $date->format('d/m'),
                'completed' => $completed,
            ]);
        }

        return $streakHistory;
    }

    private function resolveScoreColor(float $scoreKpi): string
    {
        return $scoreKpi >= 80 ? '#1D9E75' : ($scoreKpi >= 40 ? '#D85A30' : '#D4537E');
    }

    private function resolveScoreLabel(float $scoreKpi): string
    {
        return $scoreKpi >= 80 ? 'Excellent' : ($scoreKpi >= 40 ? 'En progres' : 'A ameliorer');
    }
}
