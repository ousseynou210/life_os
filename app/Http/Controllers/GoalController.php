<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProgressGoalRequest;
use App\Http\Requests\StoreGoalRequest;
use App\Http\Requests\UpdateGoalRequest;
use App\Models\Domain;
use App\Models\Goal;
use Illuminate\Http\RedirectResponse;

class GoalController extends Controller
{
    public function store(Domain $domain, StoreGoalRequest $request): RedirectResponse
    {
        Goal::create([
            'user_id'   => $request->user()->id,
            'domain_id' => $domain->id,
            'title'     => $request->title,
            'target'    => $request->target,
            'current'   => 0,
            'unit'      => $request->unit,
            'month'     => $request->month ?? now()->format('Y-m'),
        ]);

        return redirect()->route('domains.show', $domain)
            ->with('success', 'Objectif créé avec succès.');
    }

    public function update(Goal $goal, UpdateGoalRequest $request): RedirectResponse
    {
        $goal->update($request->only(['title', 'target', 'unit']));

        return redirect()->route('domains.show', $goal->domain_id)
            ->with('success', 'Objectif mis à jour.');
    }

    public function progress(Goal $goal, ProgressGoalRequest $request): RedirectResponse
    {
        $goal->update(['current' => $request->current]);

        return redirect()->route('domains.show', $goal->domain_id)
            ->with('success', 'Progression enregistrée.');
    }

    public function destroy(Goal $goal): RedirectResponse
    {
        $domainId = $goal->domain_id;

        abort_if($goal->user_id !== auth()->id(), 403);

        $goal->delete(); // cascade tasks via FK

        return redirect()->route('domains.show', $domainId)
            ->with('success', 'Objectif supprimé.');
    }
}
