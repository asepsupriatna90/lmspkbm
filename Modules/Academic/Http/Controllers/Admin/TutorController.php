<?php

namespace Modules\Academic\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Academic\Models\Tutor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TutorController extends Controller
{
    public function index()
    {
        $tutors = Tutor::with('user')->paginate(20);
        return view('academic::admin.tutors.index', compact('tutors'));
    }

    public function create()
    {
        return view('academic::admin.tutors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nip' => 'nullable|string|max:20',
            'certification_status' => 'required|in:belum,tersertifikasi',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        // Check license limit
        $featureGate = app(\Modules\License\Services\FeatureGate::class);
        $currentCount = \Modules\Academic\Models\Tutor::count();
        if (! $featureGate->enforce('tutors', $currentCount + 1)) {
            return back()->withInput()->with('error', 'Batas maksimal tutor tercapai. Upgrade lisensi untuk menambah tutor.');
        }

        DB::transaction(function () use ($request) {
            $plain = Str::random(12);
            $user = \App\User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($plain),
                'role' => 'tutor',
            ]);

            Tutor::create([
                'user_id' => $user->id,
                'nip' => $request->nip,
                'certification_status' => $request->certification_status,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.academic.tutors.index')->with('success', 'Tutor berhasil ditambahkan');
    }

    public function show(Tutor $tutor)
    {
        $tutor->load('user');
        return view('academic::admin.tutors.show', compact('tutor'));
    }

    public function edit(Tutor $tutor)
    {
        return view('academic::admin.tutors.edit', compact('tutor'));
    }

    public function update(Request $request, Tutor $tutor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $tutor->user_id,
            'nip' => 'nullable|string|max:20',
            'certification_status' => 'required|in:belum,tersertifikasi',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        DB::transaction(function () use ($request, $tutor) {
            $tutor->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $tutor->update([
                'nip' => $request->nip,
                'certification_status' => $request->certification_status,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.academic.tutors.index')->with('success', 'Tutor berhasil diperbarui');
    }

    public function destroy(Tutor $tutor)
    {
        $tutor->delete();
        return redirect()->route('admin.academic.tutors.index')->with('success', 'Tutor berhasil dihapus');
    }
}