<?php

namespace App\Contracts;

use App\Models\User;
use Carbon\Carbon;

interface ScheduleViewServiceInterface
{
    public function buildForUser(User $user, string $filter = 'all', ?Carbon $today = null): array;
}
