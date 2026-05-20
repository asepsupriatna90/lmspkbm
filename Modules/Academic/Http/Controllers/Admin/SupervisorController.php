<?php

namespace Modules\Academic\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Academic\Models\Supervisor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SupervisorController extends Controller
{
    public function index()
    {
        $supervisors = Supervisor::with('user')->paginate(20);
        return view('academic::admin.supervisors.index', compact('supervisors'));
    }

    public function create()
    {
        return view('academic::admin.supervisors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nip' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        DB::transaction(function () use ($request) {
            $plain = Str::random(12);
            $user = \App\User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($plain),
                'role' => 'pengawas',
            ]);

            Supervisor::create([
                'user_id' => $user->id,
                'nip' => $request->nip,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.academic.supervisors.index')->with('success', 'Pengawas berhasil ditambahkan');
    }

    public function show(Supervisor $supervisor)
    {
        $supervisor->load('user');
        return view('academic::admin.supervisors.show', compact('supervisor'));
    }

    public function edit(Supervisor $supervisor)
    {
        return view('academic::admin.supervisors.edit', compact('supervisor'));
    }

    public function update(Request $request, Supervisor $supervisor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $supervisor->user_id,
            'nip' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        DB::transaction(function () use ($request, $supervisor) {
            $supervisor->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $supervisor->update([
                'nip' => $request->nip,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.academic.supervisors.index')->with('success', 'Pengawas berhasil diperbarui');
    }

    public function destroy(Supervisor $supervisor)
    {
        $supervisor->delete();
        return redirect()->route('admin.academic.supervisors.index')->with('success', 'Pengawas berhasil dihapus');
    }
}