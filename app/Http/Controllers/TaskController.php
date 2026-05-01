<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Goal;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class TaskController extends Controller
{
    public function store(Goal $goal, StoreTaskRequest $request): RedirectResponse
    {
        Task::create([
            'user_id'         => $request->user()->id,
            'goal_id'         => $goal->id,
            'title'           => $request->title,
            'type'            => $request->type,
            'task_date'       => $request->task_date,
            'recurrence_days' => $request->recurrence_days,
        ]);

        return back();
    }

    public function update(Task $task, UpdateTaskRequest $request): RedirectResponse
    {
        $task->update($request->only([
            'title',
            'type',
            'task_date',
            'recurrence_days',
        ]));

        return back();
    }

    public function toggle(Task $task): JsonResponse
    {
        abort_if($task->user_id !== auth()->id(), 403);

        $task->completed_today = ! $task->completed_today;

        if ($task->completed_today) {
            $task->last_completed_at = Carbon::today();
        }

        $task->save();

        // Taux de complétion du domaine pour aujourd'hui
        $task->load('goal.domain');
        $domainId = $task->goal->domain_id;

        $domainTasks = Task::whereHas('goal', fn ($q) => $q->where('domain_id', $domainId))
            ->where('user_id', auth()->id())
            ->get()
            ->filter(fn ($t) => $t->isForToday());

        $total     = $domainTasks->count();
        $completed = $domainTasks->where('completed_today', true)->count();
        $taux      = $total > 0 ? round(($completed / $total) * 100) : 0;

        $message = $task->completed_today
            ? 'Tâche complétée !'
            : 'Tâche réouverte.';

        return response()->json([
            'completed'    => $task->completed_today,
            'taux_domaine' => $taux,
            'message'      => $message,
        ]);
    }

    public function destroy(Task $task): RedirectResponse
    {
        abort_if($task->user_id !== auth()->id(), 403);

        $task->delete();

        return back();
    }
}
