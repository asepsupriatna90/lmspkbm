<?php

namespace Modules\Academic\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Modules\Academic\Http\Requests\SemesterRequest;
use Modules\Academic\Models\Semester;
use Modules\Academic\Models\TahunAjaran;
use Modules\Academic\Services\AcademicYearService;

class SemesterController extends Controller
{
    protected AcademicYearService $academicYearService;

    public function __construct(AcademicYearService $academicYearService)
    {
        $this->academicYearService = $academicYearService;
    }

    private function buildPageContext(Request $request): array
    {
        $filters = [
            'tahun_ajaran' => $request->get('tahun_ajaran'),
            'status' => $request->get('status'),
            'search' => $request->get('q'),
        ];

        $query = Semester::with('tahunAjaran')->latest();

        if ($filters['tahun_ajaran']) {
            $query->where('tahun_ajaran_id', $filters['tahun_ajaran']);
        }

        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }

        if ($filters['search']) {
            $query->where('nama', 'like', '%' . $filters['search'] . '%');
        }

        return [
            'title' => 'Semester',
            'semesters' => $query->paginate(15),
            'tahunAjarans' => TahunAjaran::orderBy('nama', 'desc')->get(),
            'filters' => $filters,
        ];
    }

    /**
     * Display a listing of semesters
     */
    public function index(Request $request)
    {
        $filters = [
            'tahun_ajaran' => $request->get('tahun_ajaran'),
            'status' => $request->get('status'),
            'search' => $request->get('q'),
        ];

        $query = Semester::with('tahunAjaran')
            ->latest();

        if ($filters['tahun_ajaran']) {
            $query->where('tahun_ajaran_id', $filters['tahun_ajaran']);
        }

        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }

        if ($filters['search']) {
            $query->where('nama', 'like', '%' . $filters['search'] . '%');
        }

        $semesters = $query->paginate(15);
        $tahunAjarans = TahunAjaran::orderBy('nama', 'desc')->get();

        return view('academic::admin.semesters.page', [
            'title' => 'Semester',
            'semesters' => $semesters,
            'tahunAjarans' => $tahunAjarans,
            'filters' => $filters,
        ]);
    }

    /**
     * Show form for creating new semester
     */
    public function create()
    {
        // Redirect to index page with create modal open (SPMA)
        return view('academic::admin.semesters.page', array_merge(
            $this->buildPageContext(request()),
            ['openModal' => 'create']
        ));
    }

    /**
     * Store a newly created semester
     */
    public function store(SemesterRequest $request)
    {
        try {
            Semester::create($this->applyAutomaticSemesterPeriod($request->validated()));

            return redirect()->route('admin.academic.semester.index')
                ->with('success', 'Semester berhasil dibuat.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Gagal membuat semester: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified semester
     */
    public function show(Semester $semester)
    {
        $semester->load('tahunAjaran');

        return view('academic::admin.semesters.page', array_merge(
            $this->buildPageContext(request()),
            ['showSemester' => $semester]
        ));
    }

    /**
     * Show form for editing semester
     */
    public function edit(Semester $semester)
    {
        $semester->load('tahunAjaran');

        return view('academic::admin.semesters.page', array_merge(
            $this->buildPageContext(request()),
            [
                'openModal' => 'edit',
                'selectedSemester' => $semester,
            ]
        ));
    }

    /**
     * Update the specified semester
     */
    public function update(SemesterRequest $request, Semester $semester)
    {
        try {
            $semester->update($this->applyAutomaticSemesterPeriod($request->validated(), $semester));

            return redirect()->route('admin.academic.semester.index')
                ->with('success', 'Semester berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Gagal memperbarui semester: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified semester
     */
    public function destroy(Semester $semester)
    {
        try {
            $semester->delete();

            return redirect()->route('admin.academic.semester.index')
                ->with('success', 'Semester berhasil dihapus.');
        } catch (Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus semester: ' . $e->getMessage());
        }
    }

    /**
     * Activate semester
     */
    public function activate(Semester $semester)
    {
        try {
            // Deactivate other semesters in same tahun ajaran
            Semester::where('tahun_ajaran_id', $semester->tahun_ajaran_id)
                ->where('id', '!=', $semester->id)
                ->update(['status' => 'completed']);

            $semester->update(['status' => 'active']);

            return back()->with('success', 'Semester berhasil diaktifkan.');
        } catch (Exception $e) {
            return back()
                ->with('error', 'Gagal mengaktifkan semester: ' . $e->getMessage());
        }
    }

    /**
     * Archive semester
     */
    public function archive(Semester $semester)
    {
        try {
            $semester->update(['status' => 'archived']);

            return back()->with('success', 'Semester berhasil diarsipkan.');
        } catch (Exception $e) {
            return back()
                ->with('error', 'Gagal mengarsipkan semester: ' . $e->getMessage());
        }
    }

    protected function applyAutomaticSemesterPeriod(array $data, ?Semester $semester = null): array
    {
        return $this->academicYearService->applyAutomaticSemesterPeriod($data, $semester);
    }
}