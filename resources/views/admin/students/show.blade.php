@extends('layouts.admin')
@section('title', $student->full_name)
@section('portal', 'Student Profile')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-4">
        <div class="flex items-center justify-center w-16 h-16 text-xl font-bold text-white bg-blue-900 rounded-full">
            {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
        </div>
        <div>
            <h1 class="text-2xl font-bold">{{ $student->full_name }}</h1>
            <p class="text-sm text-gray-500">
                <span class="font-mono">{{ $student->index_number }}</span> • {{ $student->classRoom->name ?? '' }}
            </p>
        </div>
    </div>
    <a href="{{ route('admin.students.edit', $student) }}" class="px-4 py-2 text-sm font-medium text-white bg-blue-900 rounded-lg hover:bg-blue-800">Edit Student</a>
</div>

<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
    <div class="p-5 bg-white border border-gray-100 shadow-sm rounded-xl">
        <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase">Programme</span>
        <div class="mt-1 text-lg font-bold">{{ $student->programme->name ?? '—' }}</div>
    </div>
    <div class="p-5 bg-white border border-gray-100 shadow-sm rounded-xl">
        <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase">Residence</span>
        <div class="mt-1 text-lg font-bold">{{ $student->residential_status }} {{ $student->house ? "• {$student->house}" : '' }}</div>
    </div>
    <div class="p-5 bg-white border border-gray-100 shadow-sm rounded-xl">
        <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase">Status</span>
        <div class="mt-1 text-lg font-bold">{{ $student->status }}</div>
    </div>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
        <h3 class="mb-4 font-bold">Guardian Contact</h3>
        <dl class="space-y-2 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">Name</dt><dd class="font-medium">{{ $student->guardian_name }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Relation</dt><dd class="font-medium">{{ $student->guardian_relation }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Phone</dt><dd class="font-medium">{{ $student->guardian_phone }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd class="font-medium">{{ $student->email }}</dd></div>
        </dl>
    </div>

    <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
        <h3 class="mb-4 font-bold">Fee Summary</h3>
        @php
            $totalDue  = $student->fees->sum('amount_due');
            $totalPaid = $student->fees->sum('amount_paid');
            $balance   = $totalDue - $totalPaid;
        @endphp
        <dl class="space-y-2 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">Total Billed</dt><dd class="font-medium">GH₵ {{ number_format($totalDue, 2) }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Total Paid</dt><dd class="font-medium text-green-700">GH₵ {{ number_format($totalPaid, 2) }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Balance</dt><dd class="font-bold text-red-600">GH₵ {{ number_format($balance, 2) }}</dd></div>
        </dl>
    </div>
</div>

@endsection
