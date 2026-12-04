@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('portal', 'Admin Dashboard')
@section('content')

@php
    use App\Models\Student;
    use App\Models\Fee;
    use App\Models\Attendance;
    use App\Models\Result;

    // -------- Stat cards --------
    $totalStudents  = Student::where('status', 'Active')->count();
    $pendingCount   = Student::where('admission_status', 'pending')->count();
    $billed         = Fee::sum('amount_due');
    $paid           = Fee::sum('amount_paid');
    $outstanding    = $billed - $paid;
    $collectionRate = $billed > 0 ? round(($paid / $billed) * 100, 1) : 0;

    // -------- Attendance today --------
    $today = now()->toDateString();
    $presentToday = Attendance::whereDate('date', $today)
        ->whereIn('status', ['Present', 'Late', 'Excused'])
        ->count();
    $attendanceToday = $totalStudents > 0
        ? round(($presentToday / $totalStudents) * 100, 1)
        : 0;

    // -------- Fee collection by form (uses `form` column now) --------
    $formStats = [];
    foreach (['Form 1', 'Form 2', 'Form 3'] as $form) {
        $studentsInForm = Student::whereHas('classRoom', fn($q) => $q->where('form', $form))
            ->pluck('student_id');
        $due  = Fee::whereIn('student_id', $studentsInForm)->sum('amount_due');
        $paidForForm = Fee::whereIn('student_id', $studentsInForm)->sum('amount_paid');
        $formStats[] = [
            'label'       => $form,
            'subtitle'    => match($form) {
                'Form 1' => 'Freshmen',
                'Form 2' => 'Juniors',
                'Form 3' => 'Graduating Seniors',
            },
            'enrolled'    => $studentsInForm->count(),
            'due'         => $due,
            'paid'        => $paidForForm,
            'rate'        => $due > 0 ? round(($paidForForm / $due) * 100) : 0,
        ];
    }

    // -------- Students by house --------
    $houses = ['Nkrumah', 'Yaa Asant.', 'Danquah', 'Busia'];
    $houseColors = [
        'Nkrumah'    => 'bg-blue-500',
        'Yaa Asant.' => 'bg-red-500',
        'Danquah'    => 'bg-blue-700',
        'Busia'      => 'bg-orange-500',
    ];
    $houseCounts = [];
    $maxHouse = 0;
    foreach ($houses as $house) {
        $c = Student::where('house', $house)->count();
        $houseCounts[$house] = $c;
        $maxHouse = max($maxHouse, $c);
    }

    // -------- Recent activity --------
    $recentFees = Fee::with('student')
        ->whereNotNull('receipt_number')
        ->latest('fee_id')
        ->limit(3)
        ->get();

    $recentResults = Result::with(['student', 'subject'])
        ->latest('result_id')
        ->limit(2)
        ->get();
@endphp

{{-- HERO --}}
<div class="relative p-8 mb-6 overflow-hidden text-white bg-gradient-to-r from-blue-900 to-blue-800 rounded-2xl">
    <div class="relative z-10 md:w-2/3">
        <div class="inline-flex items-center gap-2 px-3 py-1 mb-4 text-xs font-medium rounded-full bg-white/10">
            <span class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></span>
            Forces High Executive Analytics System
        </div>
        <h1 class="mb-2 text-3xl font-bold">Admin Dashboard</h1>
        <p class="max-w-lg text-sm text-blue-100">
            Live school statistics at a glance. Real-time institutional monitoring, revenue, and roll call.
        </p>
    </div>
    <div class="absolute items-end hidden gap-2 -translate-y-1/2 right-6 top-1/2 md:flex opacity-30">
        @foreach([40, 60, 35, 75, 55, 85] as $h)
            <div class="w-3 bg-white rounded-t" style="height: {{ $h }}px;"></div>
        @endforeach
    </div>
</div>

{{-- PERFORMANCE OVERVIEW --}}
<div class="flex items-end justify-between mb-4">
    <div>
        <h2 class="text-lg font-bold">Performance Overview</h2>
        <div class="flex items-center gap-2 mt-1 text-xs">
            <span class="flex items-center gap-1 font-medium text-blue-600">
                <span class="w-1.5 h-1.5 bg-blue-600 rounded-full animate-pulse"></span> LIVE
            </span>
            <span class="text-gray-400">•</span>
            <span class="text-gray-500">Term 1, 2026/2027</span>
        </div>
    </div>
    <div class="hidden px-3 py-1 text-xs font-medium text-gray-600 bg-gray-200 rounded-full md:block">
        Burma Camp Base Station
    </div>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-1 gap-4 mb-8 md:grid-cols-4">
    <div class="p-5 bg-white border border-gray-100 shadow-sm rounded-xl">
        <div class="flex items-start justify-between mb-2">
            <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase">Total Students</span>
            <div class="p-1.5 bg-blue-50 rounded-lg text-blue-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mb-1 text-2xl font-bold">{{ number_format($totalStudents) }}</div>
        <div class="flex justify-between text-xs">
            <span class="text-gray-500">Enrolled & Verified</span>
            @if($pendingCount > 0)
                <span class="font-medium text-orange-600">{{ $pendingCount }} pending</span>
            @else
                <span class="font-medium text-green-600">All Approved</span>
            @endif
        </div>
    </div>

    <div class="p-5 bg-white border border-gray-100 shadow-sm rounded-xl">
        <div class="flex items-start justify-between mb-2">
            <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase">Collection Rate</span>
            <div class="p-1.5 bg-green-50 rounded-lg text-green-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mb-2 text-2xl font-bold">{{ $collectionRate }}%</div>
        <div class="w-full bg-gray-100 rounded-full h-1.5 mb-1">
            <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $collectionRate }}%"></div>
        </div>
        <div class="text-xs text-right text-gray-500">Fee collection rate</div>
    </div>

    <div class="p-5 bg-white border border-gray-100 shadow-sm rounded-xl">
        <div class="flex items-start justify-between mb-2">
            <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase">Present Today</span>
            <div class="p-1.5 bg-orange-50 rounded-lg text-orange-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        </div>
        <div class="mb-1 text-2xl font-bold">{{ number_format($presentToday) }}</div>
        <div class="flex justify-between text-xs">
            <span class="text-gray-500">{{ $attendanceToday }}% Daily Attendance</span>
            <span class="{{ $attendanceToday >= 90 ? 'text-green-600' : 'text-orange-600' }} font-medium">
                {{ $attendanceToday >= 90 ? 'Normal' : 'Low' }}
            </span>
        </div>
    </div>

    <div class="p-5 bg-white border border-gray-100 shadow-sm rounded-xl">
        <div class="flex items-start justify-between mb-2">
            <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase">Fees Collected</span>
            <div class="p-1.5 bg-purple-50 rounded-lg text-purple-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mb-1 text-2xl font-bold">GH₵ {{ number_format($paid, 0) }}</div>
        <div class="flex justify-between text-xs">
            <span class="text-gray-500">of GH₵ {{ number_format($billed, 0) }}</span>
            <span class="font-medium text-red-500">GH₵ {{ number_format($outstanding, 0) }} left</span>
        </div>
    </div>
</div>

{{-- MIDDLE GRID --}}
<div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-2">
    <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-bold">Fee collection by form</h3>
                <p class="text-xs text-gray-500">Targeted compliance tracking per academic batch</p>
            </div>
            <span class="px-2 py-1 text-xs font-medium text-gray-600 bg-gray-100 rounded">Term 1 Cycle</span>
        </div>

        <div class="space-y-5">
            @foreach($formStats as $stat)
                <div>
                    <div class="flex justify-between mb-1 text-sm">
                        <span class="font-medium">
                            {{ $stat['label'] }}
                            <span class="font-normal text-gray-400">({{ $stat['subtitle'] }})</span>
                        </span>
                        <span class="font-bold">{{ $stat['rate'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-1.5 mb-1">
                        <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $stat['rate'] }}%"></div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-500">
                        <span>Total Enrolled: {{ $stat['enrolled'] }}</span>
                        <span>GH₵ {{ number_format($stat['paid'], 0) }} / GH₵ {{ number_format($stat['due'], 0) }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex items-center justify-between pt-4 mt-6 text-xs border-t border-gray-100">
            <span class="text-gray-500">Target completion by Midterm: 95%</span>
            <a href="{{ route('bursar.outstanding.index') }}" class="font-medium text-blue-700 hover:underline">
                View detailed billing →
            </a>
        </div>
    </div>

    <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-bold">Students by house</h3>
                <p class="text-xs text-gray-500">Burma Camp residential distribution</p>
            </div>
            <span class="px-2 py-1 text-xs font-medium text-blue-700 rounded bg-blue-50">Cap: 350 / House</span>
        </div>

        <div class="flex items-end justify-between h-56 gap-4 px-4">
            @foreach($houseCounts as $house => $count)
                @php
                    $barHeight = $maxHouse > 0 ? (int) (($count / $maxHouse) * 160) : 0;
                    $colorClass = $houseColors[$house] ?? 'bg-blue-500';
                @endphp
                <div class="flex flex-col items-center w-full gap-2">
                    <div class="text-xs font-bold">{{ $count }}</div>
                    <div class="w-full {{ $colorClass }} rounded-t-md transition-all" style="height: {{ $barHeight }}px;"></div>
                    <div class="text-xs font-semibold leading-tight text-center">{{ $house }}</div>
                    <div class="text-[10px] text-gray-500">House {{ $loop->iteration }}</div>
                </div>
            @endforeach
        </div>

        <div class="flex items-center justify-between pt-4 mt-6 text-xs border-t border-gray-100">
            <span class="text-gray-500">Total Residential Capacity: 1,400 beds</span>
            <a href="{{ route('admin.students.index') }}" class="font-medium text-blue-700 hover:underline">
                Manage room allocation →
            </a>
        </div>
    </div>
</div>

{{-- RECENT ACTIVITY --}}
<div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <div class="flex flex-col gap-3 p-6 border-b border-gray-100 md:flex-row md:justify-between md:items-center">
        <div>
            <h3 class="font-bold">Recent activity</h3>
            <p class="text-xs text-gray-500">Real-time digital ledger of academic, bursar, and administrative events</p>
        </div>
        <div class="flex gap-2">
            <button class="text-xs font-medium bg-gray-100 text-gray-600 px-3 py-1.5 rounded-lg hover:bg-gray-200">Filter Log</button>
            <a href="{{ route('bursar.payments.index') }}" class="text-xs font-medium bg-blue-900 text-white px-3 py-1.5 rounded-lg hover:bg-blue-800">View All Payments</a>
        </div>
    </div>

    <table class="w-full text-sm text-left">
        <thead class="text-xs tracking-wider text-gray-500 uppercase bg-gray-50">
            <tr>
                <th class="px-6 py-3 font-medium">Time</th>
                <th class="px-6 py-3 font-medium">Event / Transaction Details</th>
                <th class="px-6 py-3 font-medium text-right">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($recentFees as $fee)
                <tr>
                    <td class="px-6 py-4 font-mono text-xs text-gray-500">
                        {{ $fee->payment_date ? \Carbon\Carbon::parse($fee->payment_date)->format('H:i') : '—' }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                            <span class="font-medium">
                                {{ $fee->payment_method ?? 'Payment' }} GH₵ {{ number_format($fee->amount_paid, 0) }}
                                - {{ $fee->student->full_name ?? 'Student' }}
                            </span>
                            @if($fee->receipt_number)
                                <span class="text-xs text-gray-400">(Ref: {{ $fee->receipt_number }})</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="bg-green-50 text-green-700 text-xs font-medium px-2.5 py-1 rounded-full border border-green-200">Confirmed</span>
                    </td>
                </tr>
            @endforeach

            @foreach($recentResults as $result)
                <tr>
                    <td class="px-6 py-4 font-mono text-xs text-gray-500">
                        {{ $result->date_recorded ? \Carbon\Carbon::parse($result->date_recorded)->format('H:i') : '—' }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                            <span class="font-medium">
                                Grades recorded: {{ $result->subject->name ?? 'Subject' }}
                                - {{ $result->student->full_name ?? 'Student' }}
                            </span>
                            <span class="text-xs text-gray-400">({{ $result->grade }})</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full border border-blue-200">Recorded</span>
                    </td>
                </tr>
            @endforeach

            @if($pendingCount > 0)
                <tr>
                    <td class="px-6 py-4 font-mono text-xs text-gray-500">{{ now()->format('H:i') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                            <span class="font-medium">
                                {{ $pendingCount }} new {{ \Illuminate\Support\Str::plural('application', $pendingCount) }} awaiting review
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.admissions.index') }}" class="bg-orange-50 text-orange-700 text-xs font-medium px-2.5 py-1 rounded-full border border-orange-200 hover:bg-orange-100">Review</a>
                    </td>
                </tr>
            @endif

            @if($recentFees->isEmpty() && $recentResults->isEmpty() && $pendingCount === 0)
                <tr>
                    <td colspan="3" class="px-6 py-10 text-sm text-center text-gray-400">
                        No activity yet. Start by enrolling a student or recording a payment.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="flex items-center justify-between p-4 text-xs border-t border-gray-100">
        <span class="text-gray-500">Showing latest system activity</span>
        <a href="{{ route('admin.students.index') }}" class="flex items-center gap-1 font-medium text-blue-700 hover:underline">
            Open Students Directory
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
    </div>
</div>

@endsection
