<?php

namespace Modules\Academic\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\Academic\Models\Kelas;
use Modules\Academic\Models\Paket;
use Modules\Academic\Models\Semester;
use Modules\Academic\Models\Tutor;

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
        $tutors = Tutor::with('user')->orderBy('id')->get();

        return view('academic::admin.kelas.page', [
            'title' => 'Kelas',
            'kelas' => $kelas,
            'pakets' => $pakets,
            'semesters' => $semesters,
            'tutors' => $tutors,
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
        $tutors = Tutor::with('user')->orderBy('id')->get();

        return view('academic::admin.kelas.page', array_merge([
            'title' => 'Buat Kelas Baru',
            'pakets' => $pakets,
            'semesters' => $semesters,
            'tutors' => $tutors,
            'openModal' => 'create',
        ]));
    }

    /**
     * Store a newly created kelas
     */
    public function store(Request $request)
    {
        // Check license limit
        $featureGate = app(\Modules\License\Services\FeatureGate::class);
        $currentCount = \Modules\Academic\Models\Kelas::count();
        if (! $featureGate->enforce('classes', $currentCount + 1)) {
            return back()->withInput()->with('error', 'Batas maksimal kelas tercapai. Upgrade lisensi untuk menambah kelas.');
        }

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

        $pakets = Paket::orderBy('nama')->get();
        $semesters = Semester::orderBy('nama')->get();
        $tutors = Tutor::with('user')->orderBy('id')->get();

        return view('academic::admin.kelas.page', array_merge([
            'title' => 'Detail Kelas',
            'selectedKelas' => $kelas,
            'openModal' => 'show',
            'pakets' => $pakets,
            'semesters' => $semesters,
            'tutors' => $tutors,
        ], $this->indexRequestDefaults())) ;
    }

    /**
     * Show form for editing kelas
     */
    public function edit(Kelas $kelas)
    {
        $pakets = Paket::orderBy('nama')->get();
        $semesters = Semester::orderBy('nama')->get();
        $tutors = Tutor::with('user')->orderBy('id')->get();

        return view('academic::admin.kelas.page', array_merge([
            'title' => 'Edit Kelas',
            'selectedKelas' => $kelas,
            'pakets' => $pakets,
            'semesters' => $semesters,
            'tutors' => $tutors,
            'openModal' => 'edit',
        ], $this->indexRequestDefaults()));
    }

    /**
     * Helper to provide default index filters and paginated kelas when rendering page from non-index routes
     */
    protected function indexRequestDefaults()
    {
        $filters = ['paket' => request()->get('paket'), 'semester' => request()->get('semester'), 'search' => request()->get('q')];
        $query = Kelas::with('paket', 'semester', 'tutor');
        if ($filters['paket']) $query->where('paket_id', $filters['paket']);
        if ($filters['semester']) $query->where('semester_id', $filters['semester']);
        if ($filters['search']) $query->where('nama', 'like', '%' . $filters['search'] . '%');
        $kelas = $query->paginate(15);
        return ['kelas' => $kelas, 'filters' => $filters];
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
                'name' => 'required|string|max:255|unique:classrooms,name,' . $kelasId,
                'paket_id' => 'required|exists:pakets,id',
                'semester_id' => 'required|exists:semesters,id',
                'tutor_id' => 'nullable|exists:tutors,id',
            ],
            [
                'name.unique' => 'Nama kelas sudah ada.',
            ],
            [
                'name' => 'Nama Kelas',
                'paket_id' => 'Paket',
                'semester_id' => 'Semester',
                'tutor_id' => 'Tutor',
            ]
        )->validate();
    }

    /**
     * Show assign students form
     */
    public function assignStudents(Kelas $kelas)
    {
        $students = \Modules\Academic\Models\Student::with('user')->get();
        $assignedStudents = $kelas->students()->pluck('student_id')->toArray();

        return view('academic::admin.kelas.assign-students', [
            'title' => 'Assign Siswa ke Kelas',
            'kelas' => $kelas,
            'students' => $students,
            'assignedStudents' => $assignedStudents,
        ]);
    }

    /**
     * Update student assignments
     */
    public function updateStudents(Request $request, Kelas $kelas)
    {
        $request->validate([
            'students' => 'array',
            'students.*' => 'exists:students,id',
        ]);

        $studentIds = $request->input('students', []);

        // Sync students with pivot data
        $syncData = [];
        foreach ($studentIds as $studentId) {
            $syncData[$studentId] = [
                'status' => 'aktif',
                'enrolled_at' => now(),
            ];
        }

        $kelas->students()->sync($syncData);

        return redirect()->route('admin.academic.kelas.show', $kelas)
            ->with('success', 'Siswa berhasil diassign ke kelas.');
    }
}