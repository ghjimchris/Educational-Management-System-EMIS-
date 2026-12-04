@extends('layouts.admin')
@section('title', 'Mark Attendance')
@section('portal', 'Teacher Portal — Mark Attendance')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Mark Attendance</h1>
        <p class="text-sm text-gray-500">Select a class and date, then mark each student</p>
    </div>
    <a href="{{ route('teacher.attendance.index') }}" class="text-sm text-blue-800 hover:underline">View Log →</a>
</div>

<form method="GET" class="grid grid-cols-1 gap-3 p-4 mb-6 bg-white border border-gray-100 shadow-sm rounded-xl md:grid-cols-3">
    <select name="class_id" onchange="this.form.submit()" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
        @foreach($classes as $class)
            <option value="{{ $class->class_id }}" @selected($classId == $class->class_id)>{{ $class->name }}</option>
        @endforeach
    </select>
    <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" class="px-3 py-2 text-sm border border-gray-300 rounded-lg">
    <button class="text-sm font-medium text-white bg-gray-900 rounded-lg">Load</button>
</form>

@if($students->isEmpty())
    <div class="p-10 text-center text-gray-400 bg-white border border-gray-100 shadow-sm rounded-xl">
        No active students in this class.
    </div>
@else
<form action="{{ route('teacher.attendance.store') }}" method="POST">
    @csrf
    <input type="hidden" name="class_id" value="{{ $classId }}">
    <input type="hidden" name="date" value="{{ $date }}">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="flex items-center gap-2">
            <button type="button" onclick="setAll('Present')" class="text-xs font-medium px-3 py-1.5 rounded-lg bg-green-50 text-green-700 border border-green-200 hover:bg-green-100">✓ All Present</button>
            <button type="button" onclick="setAll('Absent')"  class="text-xs font-medium px-3 py-1.5 rounded-lg bg-red-50 text-red-700 border border-red-200 hover:bg-red-100">✗ All Absent</button>
            <button type="button" onclick="setAll('Late')"    class="text-xs font-medium px-3 py-1.5 rounded-lg bg-yellow-50 text-yellow-700 border border-yellow-200 hover:bg-yellow-100">⏱ All Late</button>
        </div>
        <div class="text-xs text-gray-500">
            <span class="font-semibold text-gray-900">{{ $students->count() }}</span> students •
            Date: <span class="font-medium">{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
        </div>
    </div>

    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="text-xs tracking-wider text-gray-500 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3 font-medium">#</th>
                    <th class="px-6 py-3 font-medium">Student</th>
                    <th class="px-6 py-3 font-medium">Index No.</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium">Remarks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($students as $i => $student)
                    @php $current = $existing[$student->student_id]->status ?? 'Present'; @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $i + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-8 h-8 text-xs font-bold text-blue-800 bg-blue-100 rounded-full">
                                    {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                                </div>
                                <span class="font-medium">{{ $student->full_name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-gray-600">{{ $student->index_number }}</td>
                        <td class="px-6 py-4">
                            <div class="inline-flex overflow-hidden border border-gray-200 rounded-lg">
                                @foreach(['Present' => 'P', 'Absent' => 'A', 'Late' => 'L', 'Excused' => 'E'] as $status => $short)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="attendance[{{ $student->student_id }}]" value="{{ $status }}" class="sr-only peer" @checked($current === $status)>
                                        <span class="px-3 py-1.5 text-xs font-medium text-gray-500 peer-checked:bg-blue-900 peer-checked:text-white hover:bg-gray-50">{{ $short }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <input type="text" name="remarks[{{ $student->student_id }}]" value="{{ $existing[$student->student_id]->remarks ?? '' }}" placeholder="Optional" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex justify-end gap-3 mt-6">
        <a href="{{ route('teacher.attendance.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50">Cancel</a>
        <button type="submit" class="px-5 py-2.5 bg-blue-900 text-white rounded-lg text-sm font-medium hover:bg-blue-800">Save Attendance</button>
    </div>
</form>

<script>
    function setAll(status) {
        document.querySelectorAll('input[type="radio"][value="' + status + '"]').forEach(r => r.checked = true);
    }
</script>
@endif

@endsection
