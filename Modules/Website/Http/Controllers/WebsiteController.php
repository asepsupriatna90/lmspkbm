<?php

namespace Modules\Website\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index()
    {
        // Serve the landing view we created
        return view()->file(base_path('Modules/Website/Resources/views/landing.blade.php'));
    }

    public function login(Request $request)
    {
        // Return the existing auth login view (Breeze)
        return view('auth.login');
    }
}
