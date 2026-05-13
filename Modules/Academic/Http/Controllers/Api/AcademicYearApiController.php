<?php

namespace Modules\Academic\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Academic\Services\AcademicYearService;
use Modules\Academic\Transformers\AcademicYearResource;
use Illuminate\Http\Request;

class AcademicYearApiController extends Controller
{
    protected AcademicYearService $service;

    public function __construct(AcademicYearService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'year']);
        $data = $this->service->getAllWithFilters($filters);
        
        return AcademicYearResource::collection($data);
    }

    public function active()
    {
        $active = $this->service->getActiveAcademicYear();
        
        if (!$active) {
            return response()->json(['message' => 'No active academic year found'], 404);
        }

        return new AcademicYearResource($active->load('semesters'));
    }

    public function show($id)
    {
        $data = $this->service->getWithDetails($id);
        
        if (!$data) {
            return response()->json(['message' => 'Academic year not found'], 404);
        }

        return new AcademicYearResource($data);
    }
}
