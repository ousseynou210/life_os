<?php

namespace App\Http\Controllers;

use App\Contracts\ScheduleViewServiceInterface;
use App\Http\Requests\StoreScheduleSlotRequest;
use App\Http\Requests\UpdateScheduleSlotRequest;
use App\Models\ScheduleSlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function __construct(
        private readonly ScheduleViewServiceInterface $scheduleView,
    ) {
    }

    public function index(Request $request)
    {
        return view('schedule.index', $this->scheduleView->buildForUser(
            auth()->user(),
            $request->get('filter', 'all'),
        ));
    }

    public function store(StoreScheduleSlotRequest $request): RedirectResponse
    {
        ScheduleSlot::create([
            'user_id' => $request->user()->id,
            'domain_id' => $request->domain_id,
            'start_time' => $request->start_time,
            'title' => $request->title,
            'description' => $request->description,
            'duration_minutes' => $request->duration_minutes,
            'day_type' => $request->day_type,
        ]);

        return redirect()->route('schedule.index')
            ->with('success', 'Creneau ajoute.');
    }

    public function update(ScheduleSlot $scheduleSlot, UpdateScheduleSlotRequest $request): RedirectResponse
    {
        $scheduleSlot->update($request->validated());

        return redirect()->route('schedule.index')
            ->with('success', 'Creneau mis a jour.');
    }

    public function destroy(ScheduleSlot $scheduleSlot): RedirectResponse
    {
        abort_if($scheduleSlot->user_id !== auth()->id(), 403);

        $scheduleSlot->delete();

        return redirect()->route('schedule.index')
            ->with('success', 'Creneau supprime.');
    }
}
