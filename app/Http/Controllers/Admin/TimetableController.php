<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Staff;
use App\Models\Subject;
use App\Models\Timetable;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index(Request $request)
    {
        $classId = $request->input('class_id');
        $term    = $request->input('term', 'First Term');
        $year    = $request->input('academic_year', '2026/2027');

        $classes  = ClassRoom::orderBy('form')->get();
        $subjects = Subject::orderBy('name')->get();
        $staff    = Staff::where('status', 'Active')->orderBy('last_name')->get();

        $entries = $classId
            ? Timetable::with(['subject', 'staff'])
                ->where('class_id', $classId)
                ->where('term', $term)
                ->where('academic_year', $year)
                ->get()
            : collect();

        $days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
        $grid = [];
        foreach ($days as $day) {
            $grid[$day] = $entries->where('day_of_week', $day)->sortBy('start_time');
        }

        return view('admin.timetable.index', compact('classes', 'subjects', 'staff', 'classId', 'term', 'year', 'grid'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id'      => 'required|exists:classes,class_id',
            'subject_id'    => 'required|exists:subjects,subject_id',
            'staff_id'      => 'nullable|exists:staff,staff_id',
            'day_of_week'   => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'room'          => 'nullable|string|max:50',
            'academic_year' => 'required|string',
            'term'          => 'required|string',
        ]);

        Timetable::create($validated);

        return redirect()->route('admin.timetable.index', [
            'class_id' => $validated['class_id'],
            'term' => $validated['term'],
            'academic_year' => $validated['academic_year'],
        ])->with('success', 'Timetable slot added.');
    }

    public function destroy(Timetable $timetable)
    {
        $timetable->delete();
        return back()->with('success', 'Slot removed.');
    }
}
