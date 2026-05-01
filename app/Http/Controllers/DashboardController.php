<?php

namespace App\Http\Controllers;

use App\Contracts\DashboardMetricsServiceInterface;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardMetricsServiceInterface $dashboardMetrics,
    ) {
    }

    public function index()
    {
        return view('dashboard.index', $this->dashboardMetrics->buildForUser(Auth::user()));
    }
}
