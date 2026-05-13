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

    /**
     * Show form for creating new academic year
     */
    public function create()
    {
        return view('academic::admin.tahun-ajaran.create', [
            'title' => 'Buat Tahun Ajaran Baru',
        ]);
    }

    /**
     * Display a listing of academic years
     */
    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('q'),
            'status' => $request->get('status'),
            'year' => $request->get('year'),
        ];

        $tahunAjarans = $this->service->getAllWithFilters($filters);
        $activeYear = $this->service->getActiveAcademicYear();

        return view('academic::admin.tahun-ajaran.index', [
            'title' => 'Tahun Ajaran',
            'tahunAjarans' => $tahunAjarans,
            'activeYear' => $activeYear,
            'filters' => $filters,
        ]);
    }

    /**
     * Store a newly created academic year
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:191|regex:/^\d{4}\/\d{4}$/',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after:tanggal_mulai',
            'description' => 'nullable|string|max:1000',
            'auto_create_semesters' => 'nullable|boolean',
        ], [
            'nama.regex' => 'Format tahun ajaran harus: YYYY/YYYY (contoh: 2025/2026)',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai',
        ]);

        try {
            $this->service->create($validated);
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
    public function show($id)
    {
        $tahunAjaran = $this->service->getWithDetails($id);
        
        if (!$tahunAjaran) {
            return redirect()
                ->route('admin.academic.tahun-ajaran.index')
                ->with('error', 'Tahun ajaran tidak ditemukan.');
        }

        $statistics = $this->service->getStatistics($id);

        return view('academic::admin.tahun-ajaran.show', [
            'title' => 'Detail Tahun Ajaran',
            'tahunAjaran' => $tahunAjaran,
            'statistics' => $statistics,
        ]);
    }

    /**
     * Show form for editing academic year
     */
    public function edit($id)
    {
        $tahunAjaran = $this->service->getWithDetails($id);
        
        if (!$tahunAjaran) {
            return redirect()
                ->route('admin.academic.tahun-ajaran.index')
                ->with('error', 'Tahun ajaran tidak ditemukan.');
        }

        return view('academic::admin.tahun-ajaran.edit', [
            'title' => 'Edit Tahun Ajaran',
            'tahunAjaran' => $tahunAjaran,
        ]);
    }

    /**
     * Update the specified academic year
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:191|regex:/^\d{4}\/\d{4}$/',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after:tanggal_mulai',
            'description' => 'nullable|string|max:1000',
            'status' => 'nullable|in:draft,active,completed,archived',
        ], [
            'nama.regex' => 'Format tahun ajaran harus: YYYY/YYYY (contoh: 2025/2026)',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai',
        ]);

        try {
            $this->service->update($id, $validated);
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
