<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $stats        = $this->dashboardService->getDashboardStats();
        $recentOrders = $this->dashboardService->getRecentOrders();
        $insights     = $this->dashboardService->getActionableInsights();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'insights'));
    }
}
