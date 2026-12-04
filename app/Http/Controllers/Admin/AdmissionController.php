<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'pending');

        $applicants = Student::with(['classRoom', 'programme'])
            ->where('admission_status', $status)
            ->latest('student_id')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'pending'  => Student::where('admission_status', 'pending')->count(),
            'approved' => Student::where('admission_status', 'approved')->count(),
            'rejected' => Student::where('admission_status', 'rejected')->count(),
        ];

        return view('admin.admissions.index', compact('applicants', 'status', 'counts'));
    }

    public function show(Student $student)
    {
        $student->load(['classRoom', 'programme']);
        return view('admin.admissions.show', compact('student'));
    }

    public function approve(Student $student)
    {
        abort_unless($student->admission_status === 'pending', 400);

        $student->update([
            'admission_status' => 'approved',
            'status'           => 'Active',
            'approved_at'      => Carbon::now(),
            'approved_by'      => Auth::id(),
        ]);

        return back()->with('success', "{$student->full_name} approved. Index: {$student->index_number}");
    }

    public function reject(Request $request, Student $student)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);

        $student->update([
            'admission_status' => 'rejected',
            'status'           => 'Withdrawn',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', "{$student->full_name} rejected.");
    }
}
