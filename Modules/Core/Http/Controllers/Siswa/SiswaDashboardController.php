<?php

namespace Modules\Core\Http\Controllers\Siswa;

use Illuminate\Routing\Controller;

class SiswaDashboardController extends Controller
{
    /**
     * Display the siswa dashboard placeholder.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        // TODO: Add student dashboard summary in future phase.
        return view('core::siswa.dashboard');
    }
}
