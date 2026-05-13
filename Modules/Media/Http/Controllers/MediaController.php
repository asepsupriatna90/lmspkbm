<?php

namespace Modules\Media\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Media\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $media = Media::paginate(12);
        return view()->file(base_path('resources/views/admin/media/index.blade.php'), compact('media'));
    }

    public function store(Request $request)
    {
        // TODO: Implement in Phase 2
        return response()->json(['status' => 'Fitur sedang dikembangkan'], 503);
    }

    public function destroy(Media $media)
    {
        // TODO: Implement in Phase 2
        return back()->with('status', 'Fitur sedang dikembangkan');
    }

    public function upload(Request $request)
    {
        // TODO: Implement in Phase 2
        return response()->json(['status' => 'Fitur sedang dikembangkan'], 503);
    }
}
