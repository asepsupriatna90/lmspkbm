<?php

namespace Modules\Academic\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\Academic\Models\Kelas;
use Modules\Academic\Models\Paket;
use Modules\Academic\Models\Semester;

class KelasController extends Controller
{
    /**
     * Display a listing of kelas
     */
    public function index(Request $request)
    {
        $filters = [
            'paket' => $request->get('paket'),
            'semester' => $request->get('semester'),
            'search' => $request->get('q'),
        ];

        $query = Kelas::with('paket', 'semester', 'tutor');

        if ($filters['paket']) {
            $query->where('paket_id', $filters['paket']);
        }

        if ($filters['semester']) {
            $query->where('semester_id', $filters['semester']);
        }

        if ($filters['search']) {
            $query->where('nama', 'like', '%' . $filters['search'] . '%');
        }

        $kelas = $query->paginate(15);
        $pakets = Paket::orderBy('nama')->get();
        $semesters = Semester::orderBy('nama')->get();

        return view('academic::admin.kelas.index', [
            'title' => 'Kelas',
            'kelas' => $kelas,
            'pakets' => $pakets,
            'semesters' => $semesters,
            'filters' => $filters,
        ]);
    }

    /**
     * Show form for creating new kelas
     */
    public function create()
    {
        $pakets = Paket::orderBy('nama')->get();
        $semesters = Semester::orderBy('nama')->get();

        return view('academic::admin.kelas.create', [
            'title' => 'Buat Kelas Baru',
            'pakets' => $pakets,
            'semesters' => $semesters,
        ]);
    }

    /**
     * Store a newly created kelas
     */
    public function store(Request $request)
    {
        try {
            Kelas::create($this->validatedData($request));

            return redirect()->route('admin.academic.kelas.index')
                ->with('success', 'Kelas berhasil dibuat.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Gagal membuat kelas: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified kelas
     */
    public function show(Kelas $kelas)
    {
        $kelas->load('paket', 'semester', 'tutor', 'subjects');

        return view('academic::admin.kelas.show', [
            'title' => 'Detail Kelas',
            'kelas' => $kelas,
        ]);
    }

    /**
     * Show form for editing kelas
     */
    public function edit(Kelas $kelas)
    {
        $pakets = Paket::orderBy('nama')->get();
        $semesters = Semester::orderBy('nama')->get();

        return view('academic::admin.kelas.edit', [
            'title' => 'Edit Kelas',
            'kelas' => $kelas,
            'pakets' => $pakets,
            'semesters' => $semesters,
        ]);
    }

    /**
     * Update the specified kelas
     */
    public function update(Request $request, Kelas $kelas)
    {
        try {
            $kelas->update($this->validatedData($request, $kelas));

            return redirect()->route('admin.academic.kelas.index')
                ->with('success', 'Kelas berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Gagal memperbarui kelas: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified kelas
     */
    public function destroy(Kelas $kelas)
    {
        try {
            $kelas->delete();

            return redirect()->route('admin.academic.kelas.index')
                ->with('success', 'Kelas berhasil dihapus.');
        } catch (Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus kelas: ' . $e->getMessage());
        }
    }

    protected function validatedData(Request $request, Kelas $kelas = null): array
    {
        $kelasId = $kelas ? $kelas->id : null;

        return Validator::make(
            $request->all(),
            [
                'nama' => 'required|string|max:255|unique:kelas,nama,' . $kelasId,
                'paket_id' => 'required|exists:pakets,id',
                'semester_id' => 'required|exists:semesters,id',
                'tutor_id' => 'nullable|exists:users,id',
            ],
            [
                'nama.unique' => 'Nama kelas sudah ada.',
            ],
            [
                'nama' => 'Nama Kelas',
                'paket_id' => 'Paket',
                'semester_id' => 'Semester',
                'tutor_id' => 'Tutor',
            ]
        )->validate();
    }
}