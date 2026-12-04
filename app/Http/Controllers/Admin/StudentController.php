<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Fee;
use App\Models\Programme;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['classRoom', 'programme']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('first_name', 'like', "%{$q}%")
                  ->orWhere('last_name', 'like', "%{$q}%")
                  ->orWhere('index_number', 'like', "%{$q}%");
            });
        }
        if ($request->filled('class_id')) $query->where('class_id', $request->class_id);
        if ($request->filled('status'))   $query->where('status', $request->status);

        $students = $query->latest('student_id')->paginate(15)->withQueryString();
        $classes  = ClassRoom::orderBy('form')->get();

        return view('admin.students.index', compact('students', 'classes'));
    }

    public function create()
    {
        return view('admin.students.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validateStudent($request);
        $indexNumber = $this->generateIndexNumber();
        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('students/photos', 'public')
            : null;

        DB::transaction(function () use ($validated, $indexNumber, $photoPath) {
            $student = Student::create(array_merge($validated, [
                'index_number'    => $indexNumber,
                'enrolment_date' => $validated['enrollment_date'] ?? Carbon::now(),
                'status'          => $validated['status'] ?? 'Active',
                'admission_status'=> 'approved',
                'photo'           => $photoPath,
                'password'        => Hash::make($validated['password'] ?? 'password'),
            ]));

            Fee::create([
                'student_id'    => $student->student_id,
                'fee_type'      => 'Tuition',
                'amount_due'    => 2500.00,
                'amount_paid'   => 0.00,
                'academic_year' => '2026/2027',
                'term'          => 'First Term',
            ]);
        });

        return redirect()->route('admin.students.index')
            ->with('success', "Student {$indexNumber} enrolled successfully.");
    }

    public function show(Student $student)
    {
        $student->load(['classRoom', 'programme', 'fees', 'results.subject', 'attendance']);
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('admin.students.edit', array_merge(
            ['student' => $student],
            $this->formData()
        ));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $this->validateStudent($request, $student->student_id);

        if ($request->hasFile('photo')) {
            if ($student->photo) Storage::disk('public')->delete($student->photo);
            $validated['photo'] = $request->file('photo')->store('students/photos', 'public');
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $student->update($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student record updated.');
    }

    public function destroy(Student $student)
    {
        if ($student->photo) Storage::disk('public')->delete($student->photo);
        $student->delete();
        return back()->with('success', 'Student record removed.');
    }

    private function formData(): array
    {
        return [
            'programmes' => Programme::orderBy('name')->get(),
            'classes'    => ClassRoom::orderBy('form')->get(),
        ];
    }

    private function validateStudent(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'first_name'         => 'required|string|max:100',
            'last_name'          => 'required|string|max:100',
            'other_names'        => 'nullable|string|max:100',
            'sex'                => 'required|in:Male,Female',
            'date_of_birth'      => 'required|date|before:today',
            'programme_id'       => 'required|exists:programmes,programme_id',
            'class_id'           => 'required|exists:classes,class_id',
            'residential_status' => 'required|in:Day,Boarding',
            'house'              => 'nullable|required_if:residential_status,Boarding',
            'guardian_name'      => 'required|string|max:150',
            'guardian_phone'     => 'required|string|max:20',
            'guardian_relation'  => 'required|string|max:50',
            'enrollment_date'    => 'nullable|date',
            'status'             => 'nullable|in:Active,Graduated,Withdrawn,Suspended',
            'photo'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'email'              => 'required|email|unique:students,email' . ($ignoreId ? ",{$ignoreId},student_id" : ''),
            'password'           => ($ignoreId ? 'nullable' : 'required') . '|string|min:8',
        ]);
    }

    private function generateIndexNumber(): string
    {
        $year = Carbon::now()->year;
        $last = Student::whereYear('created_at', $year)->latest('student_id')->first();
        $next = $last ? ((int) substr($last->index_number, -4)) + 1 : 1;
        return sprintf('FSHS/%d/%04d', $year, $next);
    }
}
