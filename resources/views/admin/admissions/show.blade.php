@extends('layouts.admin')
@section('title', 'Review Application')
@section('portal', 'Admin — Application Review')
@section('content')

<a href="{{ route('admin.admissions.index') }}" class="inline-block mb-4 text-sm text-blue-800 hover:underline">← Back to Queue</a>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
            <div class="flex items-center gap-4 mb-6">
                <div class="flex items-center justify-center w-16 h-16 text-xl font-bold text-blue-800 bg-blue-100 rounded-full">
                    {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-xl font-bold">{{ $student->full_name }}</h1>
                    <p class="font-mono text-sm text-gray-500">{{ $student->index_number }}</p>
                </div>
            </div>

            <dl class="grid grid-cols-2 gap-4 text-sm">
                <div><dt class="mb-1 text-gray-500">Gender</dt><dd class="font-medium">{{ $student->sex }}</dd></div>
                <div><dt class="mb-1 text-gray-500">Date of Birth</dt><dd class="font-medium">{{ $student->date_of_birth->format('d M Y') }}</dd></div>
                <div><dt class="mb-1 text-gray-500">Programme</dt><dd class="font-medium">{{ $student->programme->name ?? '—' }}</dd></div>
                <div><dt class="mb-1 text-gray-500">Class</dt><dd class="font-medium">{{ $student->classRoom->name ?? '—' }}</dd></div>
                <div><dt class="mb-1 text-gray-500">Residence</dt><dd class="font-medium">{{ $student->residential_status }} {{ $student->house ? "• {$student->house}" : '' }}</dd></div>
                <div><dt class="mb-1 text-gray-500">Email</dt><dd class="font-medium">{{ $student->email }}</dd></div>
            </dl>
        </div>

        <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
            <h2 class="mb-4 font-bold">Guardian Information</h2>
            <dl class="grid grid-cols-2 gap-4 text-sm">
                <div><dt class="mb-1 text-gray-500">Name</dt><dd class="font-medium">{{ $student->guardian_name }}</dd></div>
                <div><dt class="mb-1 text-gray-500">Relation</dt><dd class="font-medium">{{ $student->guardian_relation }}</dd></div>
                <div><dt class="mb-1 text-gray-500">Phone</dt><dd class="font-medium">{{ $student->guardian_phone }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="space-y-4">
        <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
            <h2 class="mb-4 font-bold">Decision</h2>

            @if($student->admission_status === 'pending')
                <form action="{{ route('admin.admissions.approve', $student) }}" method="POST" class="mb-3">
                    @csrf
                    <button class="w-full bg-green-700 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-green-800 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Approve Admission
                    </button>
                </form>

                <form action="{{ route('admin.admissions.reject', $student) }}" method="POST">
                    @csrf
                    <textarea name="rejection_reason" rows="3" required placeholder="Reason for rejection..." class="w-full px-3 py-2 mb-2 text-sm border border-gray-300 rounded-lg"></textarea>
                    <button class="w-full bg-red-600 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-red-700">Reject Application</button>
                </form>
            @elseif($student->admission_status === 'approved')
                <div class="p-3 text-sm text-green-800 border border-green-200 rounded-lg bg-green-50">
                    ✓ Approved on {{ $student->approved_at?->format('d M Y') }}
                </div>
            @else
                <div class="p-3 text-sm text-red-800 border border-red-200 rounded-lg bg-red-50">
                    ✗ Rejected<br>
                    <span class="block mt-1 text-xs">{{ $student->rejection_reason }}</span>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
