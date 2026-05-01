<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveTaskNoteRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;

class TaskNoteController extends Controller
{
    public function save(Task $task, SaveTaskNoteRequest $request): JsonResponse
    {
        $task->note = $request->input('note', '');
        $task->save();

        return response()->json([
            'success'  => true,
            'saved_at' => now()->locale('fr')->isoFormat('HH:mm'),
        ]);
    }
}
