@extends('layouts.admin')
@section('title', $child->full_name . ' — Report Card')
@section('portal', 'Parent Portal — Child Report')
@section('content')

<a href="{{ route('parent.dashboard') }}" class="inline-block mb-4 text-sm text-blue-800 hover:underline">← Back to Dashboard</a>

<div class="mb-6">
    <h1 class="text-2xl font-bold">{{ $child->full_name }}</h1>
    <p class="text-sm text-gray-500">
        {{ $child->classRoom->name ?? '' }} • <span class="font-mono">{{ $child->index_number }}</span> • Term 1 Report
    </p>
</div>

<div class="mb-6 overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <div class="px-6 py-4 border-b border-gray-100"><h2 class="font-bold">Detailed Report Card</h2></div>
    <table class="w-full text-sm text-left">
        <thead class="text-xs tracking-wider text-gray-500 uppercase bg-gray-50">
            <tr>
                <th class="px-6 py-3 font-medium">Subject</th>
                <th class="px-6 py-3 font-medium text-center">Class</th>
                <th class="px-6 py-3 font-medium text-center">Exam</th>
                <th class="px-6 py-3 font-medium text-center">Total</th>
                <th class="px-6 py-3 font-medium text-center">Grade</th>
                <th class="px-6 py-3 font-medium">Remark</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($results as $r)
                <tr>
                    <td class="px-6 py-4 font-medium">{{ $r->subject->name }}</td>
                    <td class="px-6 py-4 text-center text-gray-600">{{ $r->class_score }}</td>
                    <td class="px-6 py-4 text-center text-gray-600">{{ $r->exam_score }}</td>
                    <td class="px-6 py-4 font-bold text-center">{{ $r->total_score }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2 py-1 text-xs font-bold text-blue-800 bg-blue-100 rounded">{{ $r->grade }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $r->remarks }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-gray-400">No grades recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <div class="px-6 py-4 border-b border-gray-100"><h2 class="font-bold">Recent Attendance (Last 30 Days)</h2></div>
    <div class="grid grid-cols-2 gap-2 p-6 md:grid-cols-5 lg:grid-cols-10">
        @forelse($attendance as $a)
            @php
                $color = match($a->status) {
                    'Present' => 'bg-green-500',
                    'Late'    => 'bg-yellow-500',
                    'Excused' => 'bg-blue-500',
                    'Absent'  => 'bg-red-500',
                    default   => 'bg-gray-400',
                };
            @endphp
            <div class="flex flex-col items-center">
                <div class="w-8 h-8 rounded-full {{ $color }} text-white text-xs flex items-center justify-center font-bold">
                    {{ \Carbon\Carbon::parse($a->date)->format('d') }}
                </div>
                <span class="text-[10px] text-gray-500 mt-1">{{ \Carbon\Carbon::parse($a->date)->format('M') }}</span>
            </div>
        @empty
            <p class="py-4 text-sm text-center text-gray-400 col-span-full">No attendance records.</p>
        @endforelse
    </div>
</div>

@endsection
