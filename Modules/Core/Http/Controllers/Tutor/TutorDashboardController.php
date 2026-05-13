<?php

namespace Modules\Core\Http\Controllers\Tutor;

use Illuminate\Routing\Controller;

class TutorDashboardController extends Controller
{
    /**
     * Display the tutor dashboard placeholder.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        // TODO: Add tutor dashboard components in future phase.
        return view('core::tutor.dashboard');
    }
}
