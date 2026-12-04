<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\Student;
use App\Models\Guardian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        // Generate a fresh CAPTCHA on every page load
        $captcha = $this->generateCaptcha();
        session(['captcha_code' => $captcha]);

        return view('auth.login', compact('captcha'));
    }

    public function store(Request $request): RedirectResponse
    {
        // ---- 1. Validate ----
        $request->validate([
            'user_id' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|in:admin,teacher,student,parent',
            'captcha' => 'required|string',
        ]);

        // ---- 2. CAPTCHA check ----
        if (strtoupper(trim($request->captcha)) !== strtoupper(session('captcha_code', ''))) {
            return back()
                ->withErrors(['captcha' => 'Security check did not match. Please try again.'])
                ->withInput($request->except('password', 'captcha'));
        }

        // CAPTCHA used — invalidate so it can't be reused
        session()->forget('captcha_code');

        $identifier = trim($request->user_id);
        $role       = strtolower($request->role);

        // ---- 3. Authenticate by role ----
        return match ($role) {
            'admin', 'teacher' => $this->loginStaff($request, $identifier, $role),
            'student'          => $this->loginStudent($request, $identifier),
            'parent'           => $this->loginGuardian($request, $identifier),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        Auth::guard('guardian')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /* =========================================================
       Role-specific authentication
    ========================================================= */

    private function loginStaff(Request $request, string $identifier, string $selectedRole): RedirectResponse
    {
        $staff = Staff::where('email', $identifier)
            ->orWhere('phone', $identifier)
            ->first();

        if (!$staff || !Hash::check($request->password, $staff->password)) {
            return back()
                ->withErrors(['user_id' => 'Invalid credentials for the selected role.'])
                ->withInput($request->except('password', 'captcha'));
        }

        // Role match — admin can access everything; others must match their real role
        $actualRole = strtolower($staff->role);
        if ($actualRole !== 'admin' && $actualRole !== $selectedRole) {
            return back()
                ->withErrors(['role' => "You do not have {$selectedRole} access. Your role is {$actualRole}."])
                ->withInput($request->except('password', 'captcha'));
        }

        Auth::guard('web')->login($staff, $request->boolean('remember'));
        $request->session()->regenerate();

        return match ($actualRole) {
            'admin'   => redirect()->intended(route('admin.dashboard')),
            'teacher' => redirect()->intended(route('teacher.attendance.index')),
            'bursar'  => redirect()->intended(route('bursar.payments.index')),
            default   => redirect()->intended(route('dashboard')),
        };
    }

    private function loginStudent(Request $request, string $identifier): RedirectResponse
    {
        $student = Student::where('index_number', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (!$student || !Hash::check($request->password, $student->password)) {
            return back()
                ->withErrors(['user_id' => 'Invalid student credentials.'])
                ->withInput($request->except('password', 'captcha'));
        }

        if ($student->admission_status !== 'approved') {
            return back()
                ->withErrors(['user_id' => 'Your admission is not yet approved.'])
                ->withInput($request->except('password', 'captcha'));
        }

        Auth::guard('student')->login($student, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended('/student/portal');
    }

    private function loginGuardian(Request $request, string $identifier): RedirectResponse
    {
        $guardian = Guardian::where('phone', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (!$guardian || !Hash::check($request->password, $guardian->password)) {
            return back()
                ->withErrors(['user_id' => 'Invalid parent credentials.'])
                ->withInput($request->except('password', 'captcha'));
        }

        Auth::guard('guardian')->login($guardian, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('parent.dashboard'));
    }

    /* =========================================================
       CAPTCHA generator
    ========================================================= */

    private function generateCaptcha(int $length = 5): string
    {
        // Skip ambiguous characters: 0/O, 1/I/L
        $chars = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $code  = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $code;
    }
}
