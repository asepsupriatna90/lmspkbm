<?php

namespace Modules\CBT\Http\Controllers;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // TODO: Implement CBT engine in future phase.
        return view('cbt::dashboard');
    }
}
