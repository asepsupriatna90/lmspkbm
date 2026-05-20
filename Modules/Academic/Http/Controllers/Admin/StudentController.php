<?php

namespace Modules\Academic\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Academic\Models\Student;
use Modules\Academic\Models\Paket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['user', 'paket'])->paginate(20);
        return view('academic::admin.students.index', compact('students'));
    }

    public function create()
    {
        $pakets = Paket::active()->get();
        return view('academic::admin.students.create', compact('pakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nisn' => 'nullable|string|max:20',
            'nis' => 'nullable|string|max:20',
            'paket_id' => 'required|exists:pakets,id',
            'status' => 'required|in:aktif,lulus,keluar',
        ]);

        // Check license limit
        $featureGate = app(\Modules\License\Services\FeatureGate::class);
        $currentCount = \Modules\Academic\Models\Student::count();
        if (! $featureGate->enforce('students', $currentCount + 1)) {
            return back()->withInput()->with('error', 'Batas maksimal siswa tercapai. Upgrade lisensi untuk menambah siswa.');
        }

        DB::transaction(function () use ($request) {
            $plain = Str::random(12);
            $user = \App\User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($plain),
                'role' => 'siswa',
            ]);

            Student::create([
                'user_id' => $user->id,
                'nisn' => $request->nisn,
                'nis' => $request->nis,
                'paket_id' => $request->paket_id,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.academic.students.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function show(Student $student)
    {
        $student->load(['user', 'paket', 'classrooms']);
        return view('academic::admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $pakets = Paket::active()->get();
        return view('academic::admin.students.edit', compact('student', 'pakets'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'nisn' => 'nullable|string|max:20',
            'nis' => 'nullable|string|max:20',
            'paket_id' => 'required|exists:pakets,id',
            'status' => 'required|in:aktif,lulus,keluar',
        ]);

        DB::transaction(function () use ($request, $student) {
            $student->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $student->update([
                'nisn' => $request->nisn,
                'nis' => $request->nis,
                'paket_id' => $request->paket_id,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.academic.students.index')->with('success', 'Siswa berhasil diperbarui');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('admin.academic.students.index')->with('success', 'Siswa berhasil dihapus');
    }
}