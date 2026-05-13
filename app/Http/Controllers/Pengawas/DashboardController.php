<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('pengawas.dashboard');
    }
}
