<?php

namespace App\Contracts;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

interface StreakServiceInterface
{
    public function syncDailyState(User $user, Collection $allUserTasks, ?Carbon $today = null): void;
}
