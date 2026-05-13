<?php

namespace Modules\Academic\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Modules\Academic\Models\Semester;
use Modules\Academic\Models\TahunAjaran;
use Modules\Academic\Http\Requests\SemesterRequest;

class SemesterController extends Controller
{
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
        $tahunAjarans = TahunAjaran::orderBy('tahun', 'desc')->get();

        return view('academic::admin.semesters.index', [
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
        $tahunAjarans = TahunAjaran::orderBy('tahun', 'desc')->get();

        return view('academic::admin.semesters.create', [
            'title' => 'Buat Semester Baru',
            'tahunAjarans' => $tahunAjarans,
        ]);
    }

    /**
     * Store a newly created semester
     */
    public function store(SemesterRequest $request)
    {
        try {
            Semester::create($request->validated());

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

        return view('academic::admin.semesters.show', [
            'title' => 'Detail Semester',
            'semester' => $semester,
        ]);
    }

    /**
     * Show form for editing semester
     */
    public function edit(Semester $semester)
    {
        $tahunAjarans = TahunAjaran::orderBy('tahun', 'desc')->get();

        return view('academic::admin.semesters.edit', [
            'title' => 'Edit Semester',
            'semester' => $semester,
            'tahunAjarans' => $tahunAjarans,
        ]);
    }

    /**
     * Update the specified semester
     */
    public function update(SemesterRequest $request, Semester $semester)
    {
        try {
            $semester->update($request->validated());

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
}