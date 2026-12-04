<?php

namespace App\Http\Controllers\Teacher;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $classId   = $request->input('class_id');
        $subjectId = $request->input('subject_id');
        $term      = $request->input('term', 'First Term');
        $year      = $request->input('academic_year', '2026/2027');

        $classes  = ClassRoom::orderBy('form')->get();
        $subjects = Subject::orderBy('subject_name')->get();

        $students = collect();
        $results  = collect();

        if ($classId && $subjectId) {
            $students = Student::where('class_id', $classId)->where('status', 'Active')->orderBy('last_name')->get();
            $results  = Result::where('subject_id', $subjectId)
                ->whereIn('student_id', $students->pluck('student_id'))
                ->where('term', $term)
                ->where('academic_year', $year)
                ->get()
                ->keyBy('student_id');
        }

        return view('teacher.grades.index', compact('classes', 'subjects', 'students', 'results', 'classId', 'subjectId', 'term', 'year'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id'       => 'required|exists:classes,class_id',
            'subject_id'     => 'required|exists:subjects,subject_id',
            'term'           => 'required|string',
            'academic_year'  => 'required|string',
            'class_scores'   => 'required|array',
            'class_scores.*' => 'nullable|numeric|min:0|max:30',
            'exam_scores'    => 'required|array',
            'exam_scores.*'  => 'nullable|numeric|min:0|max:70',
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['class_scores'] as $studentId => $classScore) {
                $examScore = $validated['exam_scores'][$studentId] ?? null;
                if ($classScore === null && $examScore === null) continue;

                $classScore = (int) ($classScore ?? 0);
                $examScore  = (int) ($examScore ?? 0);
                $total      = $classScore + $examScore;
                $grade      = $this->gradeFromScore($total);

                Result::updateOrCreate(
                    [
                        'student_id'    => $studentId,
                        'subject_id'    => $validated['subject_id'],
                        'term'          => $validated['term'],
                        'academic_year' => $validated['academic_year'],
                    ],
                    [
                        'class_score'   => $classScore,
                        'exam_score'    => $examScore,
                        'total_score'   => $total,
                        'grade'         => $grade['grade'],
                        'remarks'       => $grade['remark'],
                        'recorded_by'   => Auth::id(),
                        'date_recorded' => now(),
                    ]
                );
            }
        });

        return redirect()->route('teacher.grades.index', [
            'class_id'      => $validated['class_id'],
            'subject_id'    => $validated['subject_id'],
            'term'          => $validated['term'],
            'academic_year' => $validated['academic_year'],
        ])->with('success', 'Grades saved successfully.');
    }

    private function gradeFromScore(int $score): array
    {
        return match(true) {
            $score >= 80 => ['grade' => 'A1', 'remark' => 'Excellent'],
            $score >= 75 => ['grade' => 'B2', 'remark' => 'Very good'],
            $score >= 70 => ['grade' => 'B3', 'remark' => 'Good'],
            $score >= 65 => ['grade' => 'C4', 'remark' => 'Credit'],
            $score >= 60 => ['grade' => 'C5', 'remark' => 'Credit'],
            $score >= 55 => ['grade' => 'C6', 'remark' => 'Credit'],
            $score >= 50 => ['grade' => 'D7', 'remark' => 'Pass'],
            $score >= 45 => ['grade' => 'E8', 'remark' => 'Pass'],
            default      => ['grade' => 'F9', 'remark' => 'Fail'],
        };
    }
}
