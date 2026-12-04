<?php

use App\Http\Controllers\Admin\AdmissionController;
use App\Http\Controllers\Admin\SmsController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TimetableController;
use App\Http\Controllers\Auth\GuardianRegistrationController;
use App\Http\Controllers\Bursar\OutstandingController;
use App\Http\Controllers\Bursar\PaymentController;
use App\Http\Controllers\Parent\DashboardController as ParentDashboard;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Teacher\GradeController;
use Illuminate\Support\Facades\Route;

/* ================================================================
   PUBLIC ROOT
   Visiting "/" always sends you to the right place.
   - Logged-in staff    → /dashboard  (dispatcher below sends to role)
   - Logged-in guardian → /parent/dashboard
   - Guest              → /login
================================================================ */
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    if (auth('guardian')->check()) {
        return redirect()->route('parent.dashboard');
    }
    return redirect()->route('login');
});

/* ================================================================
   DASHBOARD DISPATCHER
   /dashboard is a "traffic controller" for staff.
   Every known role is sent to its real dashboard.
================================================================ */
Route::get('/dashboard', function () {
    $role = strtolower(auth()->user()->role ?? '');

    return match ($role) {
        'admin'   => redirect()->route('admin.dashboard'),
        'teacher' => redirect()->route('teacher.attendance.index'),
        'bursar'  => redirect()->route('bursar.payments.index'),
        default   => view('dashboard'),   // Breeze's generic fallback view
    };
})->middleware('auth')->name('dashboard');

Route::get('/captcha/refresh', function () {
    $chars = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
    $code  = '';
    for ($i = 0; $i < 5; $i++) {
        $code .= $chars[random_int(0, strlen($chars) - 1)];
    }
    session(['captcha_code' => $code]);
    return response()->json(['code' => $code]);
})->name('captcha.refresh');
/* ================================================================
   BREEZE AUTH ROUTES
   (login, register, password reset, POST logout)
================================================================ */
require __DIR__ . '/auth.php';

/* ================================================================
   CONVENIENCE GET LOGOUT
   Lets you type /logout in the address bar.
   The POST route from Breeze is still the primary method.
================================================================ */
Route::get('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->middleware('auth')->name('logout.get');

/* ================================================================
   ADMIN
================================================================ */
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

        Route::resource('students', StudentController::class);

        Route::get('/admissions',                    [AdmissionController::class, 'index'])->name('admissions.index');
        Route::get('/admissions/{student}',          [AdmissionController::class, 'show'])->name('admissions.show');
        Route::post('/admissions/{student}/approve', [AdmissionController::class, 'approve'])->name('admissions.approve');
        Route::post('/admissions/{student}/reject',  [AdmissionController::class, 'reject'])->name('admissions.reject');

        Route::get('/timetable',                [TimetableController::class, 'index'])->name('timetable.index');
        Route::post('/timetable',               [TimetableController::class, 'store'])->name('timetable.store');
        Route::delete('/timetable/{timetable}', [TimetableController::class, 'destroy'])->name('timetable.destroy');

        Route::get('/sms',  [SmsController::class, 'index'])->name('sms.index');
        Route::post('/sms', [SmsController::class, 'send'])->name('sms.send');
    });

/* ================================================================
   TEACHER (admin can also access)
================================================================ */
Route::middleware(['auth', 'role:teacher,admin'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/attendance',        [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/mark',   [AttendanceController::class, 'mark'])->name('attendance.mark');
        Route::post('/attendance/store', [AttendanceController::class, 'store'])->name('attendance.store');

        Route::get('/grades',  [GradeController::class, 'index'])->name('grades.index');
        Route::post('/grades', [GradeController::class, 'store'])->name('grades.store');
    });

/* ================================================================
   BURSAR (admin can also access)
================================================================ */
Route::middleware(['auth', 'role:bursar,admin'])
    ->prefix('bursar')
    ->name('bursar.')
    ->group(function () {
        Route::get('/payments',               [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/create',        [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments',              [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{fee}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');

        Route::get('/outstanding', [OutstandingController::class, 'index'])->name('outstanding.index');
    });

/* ================================================================
   GUARDIAN REGISTRATION (public)
================================================================ */
Route::middleware('guest:guardian')->group(function () {
    Route::get('/register/guardian',  [GuardianRegistrationController::class, 'create'])->name('guardian.register');
    Route::post('/register/guardian', [GuardianRegistrationController::class, 'store'])->name('guardian.register.store');
});

/* ================================================================
   PARENT PORTAL
================================================================ */
Route::middleware(['auth:guardian'])
    ->prefix('parent')
    ->name('parent.')
    ->group(function () {
        Route::get('/dashboard',       [ParentDashboard::class, 'index'])->name('dashboard');
        Route::get('/child/{student}', [ParentDashboard::class, 'child'])->name('child');

        Route::post('/logout', function () {
            auth('guardian')->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect()->route('login');
        })->name('logout');
    });

    Route::middleware(['auth:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/portal', fn() => view('student.portal'))->name('portal');

    Route::post('/logout', function () {
        auth('student')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});
