<?php

namespace App\Http\Controllers\Bursar;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Student;
use Illuminate\Http\Request;

class OutstandingController extends Controller
{
    public function index(Request $request)
    {
        $classId    = $request->input('class_id');
        $minBalance = $request->input('min_balance', 1);

        $query = Student::with(['classRoom', 'fees'])->where('status', 'Active');
        if ($classId) $query->where('class_id', $classId);

        $students = $query->get()->map(function ($student) {
            $due  = $student->fees->sum('amount_due');
            $paid = $student->fees->sum('amount_paid');
            return [
                'student' => $student,
                'due'     => $due,
                'paid'    => $paid,
                'balance' => $due - $paid,
                'rate'    => $due > 0 ? round(($paid / $due) * 100, 1) : 100,
            ];
        })->filter(fn($row) => $row['balance'] >= $minBalance)
          ->sortByDesc('balance')
          ->values();

        $classes = ClassRoom::orderBy('form')->get();

        $byClass = $students->groupBy(fn($row) => $row['student']->classRoom->name ?? 'No Class')
            ->map(fn($rows) => [
                'count'   => $rows->count(),
                'balance' => $rows->sum('balance'),
                'due'     => $rows->sum('due'),
                'paid'    => $rows->sum('paid'),
            ]);

        return view('bursar.outstanding.index', compact('students', 'classes', 'byClass', 'classId', 'minBalance'));
    }
}
