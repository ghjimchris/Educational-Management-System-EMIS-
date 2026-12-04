<?php

namespace App\Http\Controllers\Teacher;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date    = $request->input('date', Carbon::today()->toDateString());
        $classId = $request->input('class_id');
        $classes = ClassRoom::orderBy('form')->get();

        $query = Attendance::with(['student', 'classRoom'])->whereDate('date', $date);
        if ($classId) $query->where('class_id', $classId);

        $records = $query->latest('attendance_id')->paginate(20)->withQueryString();

        return view('teacher.attendance.index', compact('records', 'classes', 'date', 'classId'));
    }

    public function mark(Request $request)
    {
        $classes = ClassRoom::orderBy('form')->get();
        $classId = $request->input('class_id', $classes->first()->class_id ?? null);
        $date    = $request->input('date', Carbon::today()->toDateString());

        $students = $classId
            ? Student::where('class_id', $classId)->where('status', 'Active')->orderBy('last_name')->get()
            : collect();

        $existing = Attendance::where('class_id', $classId)
            ->whereDate('date', $date)
            ->get()
            ->keyBy('student_id');

        return view('teacher.attendance.mark', compact('classes', 'students', 'classId', 'date', 'existing'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id'     => 'required|exists:classes,class_id',
            'date'         => 'required|date',
            'attendance'   => 'required|array',
            'attendance.*' => 'in:Present,Absent,Late,Excused',
            'remarks'      => 'nullable|array',
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['attendance'] as $studentId => $status) {
                Attendance::updateOrCreate(
                    ['student_id' => $studentId, 'date' => $validated['date']],
                    [
                        'class_id'  => $validated['class_id'],
                        'status'    => $status,
                        'remarks'   => $validated['remarks'][$studentId] ?? null,
                        'marked_by' => Auth::id(),
                    ]
                );
            }
        });

        return redirect()->route('teacher.attendance.mark', [
            'class_id' => $validated['class_id'],
            'date'     => $validated['date'],
        ])->with('success', 'Attendance saved successfully.');
    }
}
