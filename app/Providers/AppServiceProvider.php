<?php

namespace App\Providers;

use App\Contracts\DashboardMetricsServiceInterface;
use App\Contracts\DomainAnalyticsServiceInterface;
use App\Contracts\DomainManagementServiceInterface;
use App\Contracts\ScheduleViewServiceInterface;
use App\Contracts\StreakServiceInterface;
use App\Models\Domain;
use App\Services\DashboardMetricsService;
use App\Services\DomainAnalyticsService;
use App\Services\DomainManagementService;
use App\Services\ScheduleViewService;
use App\Services\StreakService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DashboardMetricsServiceInterface::class, DashboardMetricsService::class);
        $this->app->bind(DomainAnalyticsServiceInterface::class, DomainAnalyticsService::class);
        $this->app->bind(DomainManagementServiceInterface::class, DomainManagementService::class);
        $this->app->bind(ScheduleViewServiceInterface::class, ScheduleViewService::class);
        $this->app->bind(StreakServiceInterface::class, StreakService::class);
    }

    public function boot(): void
    {
        Carbon::setLocale('fr');

        View::composer('layouts.app', function ($view) {
            $domains = Auth::check()
                ? Domain::where('user_id', Auth::id())->orderBy('order_index')->get()
                : collect();

            $view->with('sidebarDomains', $domains);
        });
    }
}
