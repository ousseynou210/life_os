<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveNoteRequest;
use App\Models\Domain;
use App\Models\Note;
use Illuminate\Http\JsonResponse;

class NoteController extends Controller
{
    public function save(Domain $domain, SaveNoteRequest $request): JsonResponse
    {
        Note::updateOrCreate(
            ['domain_id' => $domain->id],
            [
                'user_id'    => $request->user()->id,
                'content'    => $request->input('content', ''),
                'updated_at' => now(),
            ]
        );

        return response()->json(['success' => true]);
    }
}
