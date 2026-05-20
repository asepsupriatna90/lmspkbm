<?php

namespace Modules\Academic\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Academic\Models\Schedule;
use Modules\Academic\Http\Requests\ScheduleRequest;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::latest()->paginate(15);
        return view('academic::admin.schedules.page', ['schedules' => $schedules]);
    }

    public function create()
    {
        $schedules = Schedule::latest()->paginate(15);
        return view('academic::admin.schedules.page', array_merge(['schedules' => $schedules], ['openModal' => 'create']));
    }

    public function store(ScheduleRequest $request)
    {
        $schedule = Schedule::create($request->validated());
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show(Schedule $schedule)
    {
        $schedules = Schedule::latest()->paginate(15);
        return view('academic::admin.schedules.page', array_merge(['schedules' => $schedules], ['openModal' => 'show', 'showSchedule' => $schedule]));
    }

    public function edit(Schedule $schedule)
    {
        $schedules = Schedule::latest()->paginate(15);
        return view('academic::admin.schedules.page', array_merge(['schedules' => $schedules], ['openModal' => 'edit', 'selectedSchedule' => $schedule]));
    }

    public function update(ScheduleRequest $request, Schedule $schedule)
    {
        $schedule->update($request->validated());
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
