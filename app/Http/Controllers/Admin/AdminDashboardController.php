<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminAnalyticsService;
use Illuminate\Contracts\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly AdminAnalyticsService $analytics,
    ) {
    }

    public function index(): View
    {
        return view('admin.dashboard', [
            'userStats' => $this->analytics->userStats(),
            'assessmentStats' => $this->analytics->assessmentStats(),
            'jobStats' => $this->analytics->jobStats(),
            'applicationStats' => $this->analytics->applicationStats(),
            'tracerStats' => $this->analytics->tracerStats(),
            'platformSummary' => $this->analytics->platformSummary(),
            'recentActivities' => $this->analytics->recentActivities(8),
        ]);
    }
}
