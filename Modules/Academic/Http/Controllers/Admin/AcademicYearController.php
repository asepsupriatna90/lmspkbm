<?php

namespace Modules\Academic\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Modules\Academic\Services\AcademicYearService;
use Modules\Academic\Http\Requests\AcademicYearRequest;

class AcademicYearController extends Controller
{
    protected AcademicYearService $service;

    public function __construct(AcademicYearService $service)
    {
        $this->service = $service;
    }

    private function buildPageContext(Request $request): array
    {
        $filters = [
            'search' => $request->get('q'),
            'status' => $request->get('status'),
            'year' => $request->get('year'),
        ];

        return [
            'title' => 'Tahun Ajaran',
            'tahunAjarans' => $this->service->getAllWithFilters($filters),
            'activeYear' => $this->service->getActiveAcademicYear(),
            'filters' => $filters,
        ];
    }

    /**
     * Show form for creating new academic year
     */
    public function create(Request $request)
    {
        return view('academic::admin.tahun-ajaran.page', array_merge(
            $this->buildPageContext($request),
            ['openModal' => 'create']
        ));
    }

    /**
     * Display a listing of academic years
     */
    public function index(Request $request)
    {
        return view('academic::admin.tahun-ajaran.page', $this->buildPageContext($request));
    }

    /**
     * Store a newly created academic year
     */
    public function store(AcademicYearRequest $request)
    {
        try {
            $this->service->create($request->validated());
            return redirect()
                ->route('admin.academic.tahun-ajaran.index')
                ->with('success', 'Tahun ajaran berhasil ditambahkan.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified academic year
     */
    public function show(Request $request, $id)
    {
        $tahunAjaran = $this->service->getWithDetails($id);
        
        if (!$tahunAjaran) {
            return redirect()
                ->route('admin.academic.tahun-ajaran.index')
                ->with('error', 'Tahun ajaran tidak ditemukan.');
        }

        return view('academic::admin.tahun-ajaran.page', array_merge(
            $this->buildPageContext($request),
            [
                'showAcademicYear' => $tahunAjaran,
                'showStatistics' => $this->service->getStatistics($id),
            ]
        ));
    }

    /**
     * Show form for editing academic year
     */
    public function edit(Request $request, $id)
    {
        $tahunAjaran = $this->service->getWithDetails($id);
        
        if (!$tahunAjaran) {
            return redirect()
                ->route('admin.academic.tahun-ajaran.index')
                ->with('error', 'Tahun ajaran tidak ditemukan.');
        }

        return view('academic::admin.tahun-ajaran.page', array_merge(
            $this->buildPageContext($request),
            [
                'openModal' => 'edit',
                'selectedAcademicYear' => $tahunAjaran,
            ]
        ));
    }

    /**
     * Update the specified academic year
     */
    public function update(AcademicYearRequest $request, $id)
    {
        try {
            $this->service->update($id, $request->validated());
            return redirect()
                ->route('admin.academic.tahun-ajaran.index')
                ->with('success', 'Tahun ajaran berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Activate academic year
     */
    public function activate($id)
    {
        try {
            $this->service->activate($id);
            return redirect()
                ->route('admin.academic.tahun-ajaran.index')
                ->with('success', 'Tahun ajaran berhasil diaktifkan. Tahun ajaran sebelumnya otomatis dinonaktifkan.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Archive academic year
     */
    public function archive($id)
    {
        try {
            $this->service->archive($id);
            return redirect()
                ->route('admin.academic.tahun-ajaran.index')
                ->with('success', 'Tahun ajaran berhasil diarsipkan.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified academic year
     */
    public function destroy($id)
    {
        try {
            $this->service->delete($id);
            return redirect()
                ->route('admin.academic.tahun-ajaran.index')
                ->with('success', 'Tahun ajaran berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
}
