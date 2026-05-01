<?php

namespace App\Contracts;

use App\Models\User;
use Carbon\Carbon;

interface DashboardMetricsServiceInterface
{
    public function buildForUser(User $user, ?Carbon $today = null): array;
}
