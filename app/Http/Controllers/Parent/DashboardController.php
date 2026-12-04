<?php

namespace App\Http\Controllers\Parent;
use App\Models\Guardian;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Result;

class DashboardController extends Controller
{
    public function index()
    {
        $guardian = auth('guardian')->user();

        if (!$guardian) {
            abort(403, 'Guardian login required.');
        }

        $children = $guardian->students()->with(['classRoom', 'programme', 'fees'])->get();

        $summaries = $children->map(function ($child) {
            $results = Result::where('student_id', $child->student_id)
                ->where('term', 'First Term')->where('academic_year', '2026/2027')->get();

            $totalDue  = $child->fees->sum('amount_due');
            $totalPaid = $child->fees->sum('amount_paid');

            return [
                'child'          => $child,
                'gpa'            => $this->calculateGpa($results),
                'subjects_count' => $results->count(),
                'fee_due'        => $totalDue,
                'fee_paid'       => $totalPaid,
                'balance'        => $totalDue - $totalPaid,
                'attendance'     => $this->attendanceRate($child),
            ];
        });

        return view('parent.dashboard', compact('guardian', 'summaries'));
    }

    public function child($studentId)
    {
        $guardian = auth('guardian')->user();
        $child    = $guardian->students()->with(['classRoom', 'programme'])->findOrFail($studentId);

        $results = Result::with('subject')
            ->where('student_id', $child->student_id)
            ->where('term', 'First Term')->where('academic_year', '2026/2027')->get();

        $attendance = Attendance::where('student_id', $child->student_id)->latest('date')->limit(30)->get();

        return view('parent.child', compact('guardian', 'child', 'results', 'attendance'));
    }

    private function calculateGpa($results): float
    {
        if ($results->isEmpty()) return 0.0;
        $points = 0;
        foreach ($results as $r) {
            $points += match($r->grade) {
                'A1' => 4.0, 'B2' => 3.5, 'B3' => 3.0,
                'C4' => 2.75, 'C5' => 2.5, 'C6' => 2.25,
                'D7' => 2.0, 'E8' => 1.5, default => 0.0,
            };
        }
        return round($points / $results->count(), 2);
    }

    private function attendanceRate($student): float
    {
        $total = $student->attendance()->count();
        if ($total === 0) return 100.0;
        $present = $student->attendance()->whereIn('status', ['Present','Late','Excused'])->count();
        return round(($present / $total) * 100, 1);
    }
}
