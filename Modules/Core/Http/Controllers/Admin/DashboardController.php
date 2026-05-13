<?php

namespace Modules\Core\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use Modules\Core\Services\DashboardService;

class DashboardController extends Controller
{
    private DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Display admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('core::admin.dashboard', [
            'dashboard' => $this->dashboardService->getAdminDashboardData(),
        ]);
    }
}