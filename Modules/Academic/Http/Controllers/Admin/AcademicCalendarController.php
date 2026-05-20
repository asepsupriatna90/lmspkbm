<?php

namespace Modules\Academic\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use Modules\Academic\Models\AcademicCalendar;
use Modules\Academic\Http\Requests\AcademicCalendarRequest;

class AcademicCalendarController extends Controller
{
    public function index()
    {
        $calendars = AcademicCalendar::latest()->paginate(15);
        $tahunAjarans = \Modules\Academic\Models\TahunAjaran::orderBy('nama','desc')->get();
        $semesters = \Modules\Academic\Models\Semester::orderBy('nama')->get();
        return view('academic::admin.academic-calendars.page', compact('calendars','tahunAjarans','semesters'));
    }

    public function create()
    {
        $calendars = AcademicCalendar::latest()->paginate(15);
        $tahunAjarans = \Modules\Academic\Models\TahunAjaran::orderBy('nama','desc')->get();
        $semesters = \Modules\Academic\Models\Semester::orderBy('nama')->get();
        return view('academic::admin.academic-calendars.page', array_merge(compact('calendars','tahunAjarans','semesters'), ['openModal' => 'create']));
    }

    public function store(AcademicCalendarRequest $request)
    {
        $calendar = AcademicCalendar::create($request->validated());
        return redirect()->route('admin.academic-calendars.index')->with('success', 'Kalender akademik berhasil ditambahkan.');
    }

    public function show(AcademicCalendar $academic_calendar)
    {
        $calendars = AcademicCalendar::latest()->paginate(15);
        $tahunAjarans = \Modules\Academic\Models\TahunAjaran::orderBy('nama','desc')->get();
        $semesters = \Modules\Academic\Models\Semester::orderBy('nama')->get();
        return view('academic::admin.academic-calendars.page', array_merge(compact('calendars','tahunAjarans','semesters'), ['openModal' => 'show', 'showCalendar' => $academic_calendar]));
    }

    public function edit(AcademicCalendar $academic_calendar)
    {
        $calendars = AcademicCalendar::latest()->paginate(15);
        $tahunAjarans = \Modules\Academic\Models\TahunAjaran::orderBy('nama','desc')->get();
        $semesters = \Modules\Academic\Models\Semester::orderBy('nama')->get();
        return view('academic::admin.academic-calendars.page', array_merge(compact('calendars','tahunAjarans','semesters'), ['openModal' => 'edit', 'selectedCalendar' => $academic_calendar]));
    }

    public function update(AcademicCalendarRequest $request, AcademicCalendar $academic_calendar)
    {
        $academic_calendar->update($request->validated());
        return redirect()->route('admin.academic-calendars.index')->with('success', 'Kalender akademik berhasil diperbarui.');
    }

    public function destroy(AcademicCalendar $academic_calendar)
    {
        $academic_calendar->delete();
        return redirect()->route('admin.academic-calendars.index')->with('success', 'Kalender akademik berhasil dihapus.');
    }
}
