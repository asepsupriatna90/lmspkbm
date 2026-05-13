<?php

namespace Modules\Core\Http\Controllers\Admin;

use Illuminate\Routing\Controller;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard placeholder.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        // TODO: Add admin dashboard widgets in future phase.
        return view('core::admin.dashboard');
    }
}
