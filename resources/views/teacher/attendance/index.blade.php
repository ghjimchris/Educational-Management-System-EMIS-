@extends('layouts.admin')
@section('title', 'Attendance Log')
@section('portal', 'Teacher Portal — Attendance')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Attendance Log</h1>
        <p class="text-sm text-gray-500">History of marked attendance by class and date</p>
    </div>
    <a href="{{ route('teacher.attendance.mark') }}" class="bg-blue-900 text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:bg-blue-800">Mark Attendance</a>
</div>

<form method="GET" class="grid grid-cols-1 gap-3 p-4 mb-6 bg-white border border-gray-100 shadow-sm rounded-xl md:grid-cols-3">
    <input type="date" name="date" value="{{ $date }}" class="px-3 py-2 text-sm border border-gray-300 rounded-lg">
    <select name="class_id" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
        <option value="">All Classes</option>
        @foreach($classes as $class)
            <option value="{{ $class->class_id }}" @selected($classId == $class->class_id)>{{ $class->name }}</option>
        @endforeach
    </select>
    <button class="text-sm font-medium text-white bg-gray-900 rounded-lg">Filter</button>
</form>

<div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <table class="w-full text-sm text-left">
        <thead class="text-xs tracking-wider text-gray-500 uppercase bg-gray-50">
            <tr>
                <th class="px-6 py-3 font-medium">Date</th>
                <th class="px-6 py-3 font-medium">Student</th>
                <th class="px-6 py-3 font-medium">Class</th>
                <th class="px-6 py-3 font-medium">Status</th>
                <th class="px-6 py-3 font-medium">Marked By</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($records as $record)
                <tr>
                    <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($record->date)->format('d M Y') }}</td>
                    <td class="px-6 py-4 font-medium">{{ $record->student->full_name ?? '—' }}</td>
                    <td class="px-6 py-4 text-gray-700">{{ $record->classRoom->name ?? '—' }}</td>
                    <td class="px-6 py-4">
                        @php
                            $tone = match($record->status) {
                                'Present' => 'bg-green-50 text-green-700 border-green-200',
                                'Absent'  => 'bg-red-50 text-red-700 border-red-200',
                                'Late'    => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                                'Excused' => 'bg-blue-50 text-blue-700 border-blue-200',
                            };
                        @endphp
                        <span class="{{ $tone }} text-xs font-medium px-2.5 py-1 rounded-full border">{{ $record->status }}</span>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-600">{{ $record->markedBy->first_name ?? 'System' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">No attendance records for these filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $records->links() }}</div>

@endsection
