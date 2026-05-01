<?php

namespace App\Services;

use App\Contracts\ScheduleViewServiceInterface;
use App\Models\Domain;
use App\Models\ScheduleSlot;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class ScheduleViewService implements ScheduleViewServiceInterface
{
    public function buildForUser(User $user, string $filter = 'all', ?Carbon $today = null): array
    {
        $today ??= Carbon::today();
        $todayFr = Task::frenchDayFor($today);
        $dayTypes = match ($filter) {
            'weekday' => ['all', 'weekday'],
            'weekend' => ['all', 'weekend'],
            default => ['all', 'weekday', 'weekend'],
        };

        $fixedSlots = ScheduleSlot::with('domain')
            ->where('user_id', $user->id)
            ->whereIn('day_type', $dayTypes)
            ->get();

        $ponctuelles = Task::with('goal.domain')
            ->where('user_id', $user->id)
            ->where('type', 'ponctuelle')
            ->whereDate('task_date', $today)
            ->get();

        $recurrentes = Task::with('goal.domain')
            ->where('user_id', $user->id)
            ->where('type', 'recurrente')
            ->whereJsonContains('recurrence_days', $todayFr)
            ->get();

        $slots = collect()
            ->merge($fixedSlots->map(fn ($slot) => $this->mapScheduleSlot($slot)))
            ->merge($ponctuelles->map(fn ($task) => $this->mapTask($task, 'ponctuelle')))
            ->merge($recurrentes->map(fn ($task) => $this->mapTask($task, 'recurrente')))
            ->sortBy(fn ($item) => $item->start_time ?? '99:99:99')
            ->values();

        $domains = Domain::where('user_id', $user->id)
            ->orderBy('order_index')
            ->get();

        return [
            'slots' => $slots,
            'domains' => $domains,
            'filter' => $filter,
            'today' => $today,
        ];
    }

    private function mapScheduleSlot(ScheduleSlot $slot): object
    {
        return (object) [
            'start_time' => $slot->start_time,
            'duration' => $slot->duration_minutes,
            'title' => $slot->title,
            'description' => $slot->description,
            'domain_color' => $slot->domain->color ?? '#534AB7',
            'domain_name' => $slot->domain->name ?? '-',
            'type_label' => 'creneau',
            'day_type' => $slot->day_type,
            'is_slot' => true,
            'model' => $slot,
        ];
    }

    private function mapTask(Task $task, string $typeLabel): object
    {
        return (object) [
            'start_time' => null,
            'duration' => null,
            'title' => $task->title,
            'description' => null,
            'domain_color' => $task->goal->domain->color ?? '#534AB7',
            'domain_name' => $task->goal->domain->name ?? '-',
            'type_label' => $typeLabel,
            'day_type' => null,
            'is_slot' => false,
            'model' => $task,
        ];
    }
}
