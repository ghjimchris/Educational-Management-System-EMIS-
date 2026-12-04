<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuardianRegistrationController extends Controller
{
    public function create()
    {
        return view('auth.register-guardian');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'relation'      => 'required|string|max:50',
            'phone_number'  => 'required|string|unique:guardians,phone_number',
            'email'         => 'nullable|email|unique:guardians,email',
            'occupation'    => 'nullable|string|max:100',
            'address'       => 'nullable|string|max:255',
            'password'      => 'required|string|min:8|confirmed',
            'student_index' => 'required|string|exists:students,index_number',
        ]);

        $student = Student::where('index_number', $request->student_index)->firstOrFail();

        $guardian = Guardian::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'relation'   => $validated['relation'],
            'phone_number' => $validated['phone_number'],
            'email'      => $validated['email'] ?? null,
            'occupation' => $validated['occupation'] ?? null,
            'address'    => $validated['address'] ?? null,
            'password'   => Hash::make($validated['password']),
        ]);

        $guardian->students()->attach($student->student_id, ['is_primary' => true]);

        return redirect()->route('login')->with('success', 'Guardian account created. Please sign in.');
    }
}
