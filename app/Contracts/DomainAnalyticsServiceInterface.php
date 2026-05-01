<?php

namespace App\Contracts;

use App\Models\Domain;
use Carbon\Carbon;

interface DomainAnalyticsServiceInterface
{
    public function buildShowData(Domain $domain, ?Carbon $today = null): array;
}
