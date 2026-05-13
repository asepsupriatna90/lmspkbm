<?php

namespace Modules\LMS\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function section(Request $request, string $layout, string $title, string $headline, string $message)
    {
        return view('lms::portal.section', compact('layout', 'title', 'headline', 'message'));
    }
}
