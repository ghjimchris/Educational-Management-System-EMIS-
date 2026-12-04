@extends('layouts.admin')
@section('title', 'Enter Grades')
@section('portal', 'Teacher Portal — Grades')
@section('content')

<h1 class="mb-1 text-2xl font-bold">Enter Grades</h1>
<p class="mb-6 text-sm text-gray-500">Select a class and subject, then enter class and exam scores</p>

<form method="GET" class="grid grid-cols-1 gap-3 p-4 mb-6 bg-white border border-gray-100 shadow-sm rounded-xl md:grid-cols-5">
    <select name="class_id" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
        <option value="">Select Class</option>
        @foreach($classes as $class)
            <option value="{{ $class->class_id }}" @selected($classId == $class->class_id)>{{ $class->name }}</option>
        @endforeach
    </select>
    <select name="subject_id" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
        <option value="">Select Subject</option>
        @foreach($subjects as $subject)
            <option value="{{ $subject->subject_id }}" @selected($subjectId == $subject->subject_id)>{{ $subject->name }}</option>
        @endforeach
    </select>
    <select name="term" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
        @foreach(['Term 1','Term 2','Term 3'] as $t)
            <option value="{{ $t }}" @selected($term === $t)>{{ $t }}</option>
        @endforeach
    </select>
    <input type="text" name="academic_year" value="{{ $year }}" class="px-3 py-2 text-sm border border-gray-300 rounded-lg">
    <button class="text-sm font-medium text-white bg-blue-900 rounded-lg hover:bg-blue-800">Load</button>
</form>

@if($students->isNotEmpty())
<form action="{{ route('teacher.grades.store') }}" method="POST">
    @csrf
    <input type="hidden" name="class_id" value="{{ $classId }}">
    <input type="hidden" name="subject_id" value="{{ $subjectId }}">
    <input type="hidden" name="term" value="{{ $term }}">
    <input type="hidden" name="academic_year" value="{{ $year }}">

    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="text-xs tracking-wider text-gray-500 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3 font-medium">#</th>
                    <th class="px-6 py-3 font-medium">Student</th>
                    <th class="px-6 py-3 font-medium">Class Score (/30)</th>
                    <th class="px-6 py-3 font-medium">Exam Score (/70)</th>
                    <th class="px-6 py-3 font-medium">Total (/100)</th>
                    <th class="px-6 py-3 font-medium">Grade</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($students as $i => $student)
                    @php
                        $existing = $results[$student->student_id] ?? null;
                        $cs = old("class_scores.{$student->student_id}", $existing->class_score ?? '');
                        $es = old("exam_scores.{$student->student_id}", $existing->exam_score ?? '');
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $i + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-8 h-8 text-xs font-bold text-blue-800 bg-blue-100 rounded-full">
                                    {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-medium">{{ $student->full_name }}</div>
                                    <div class="font-mono text-xs text-gray-500">{{ $student->index_number }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <input type="number" min="0" max="30" step="1" name="class_scores[{{ $student->student_id }}]" value="{{ $cs }}" data-role="class" data-student="{{ $student->student_id }}" class="w-24 px-2 py-1 text-sm border border-gray-300 rounded">
                        </td>
                        <td class="px-6 py-4">
                            <input type="number" min="0" max="70" step="1" name="exam_scores[{{ $student->student_id }}]" value="{{ $es }}" data-role="exam" data-student="{{ $student->student_id }}" class="w-24 px-2 py-1 text-sm border border-gray-300 rounded">
                        </td>
                        <td class="px-6 py-4 font-bold" data-role="total" data-student="{{ $student->student_id }}">
                            {{ $existing->total_score ?? '—' }}
                        </td>
                        <td class="px-6 py-4" data-role="grade" data-student="{{ $student->student_id }}">
                            @if($existing)
                                <span class="px-2 py-1 text-xs font-bold text-blue-800 bg-blue-100 rounded">{{ $existing->grade }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex justify-end gap-3 mt-6">
        <a href="{{ route('teacher.grades.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50">Clear</a>
        <button type="submit" class="px-5 py-2.5 bg-blue-900 text-white rounded-lg text-sm font-medium hover:bg-blue-800">Save All Grades</button>
    </div>
</form>

<script>
    const gradeFor = (s) => {
        if (s >= 80) return ['A1','bg-green-100 text-green-800'];
        if (s >= 75) return ['B2','bg-blue-100 text-blue-800'];
        if (s >= 70) return ['B3','bg-blue-100 text-blue-800'];
        if (s >= 65) return ['C4','bg-yellow-100 text-yellow-800'];
        if (s >= 60) return ['C5','bg-yellow-100 text-yellow-800'];
        if (s >= 55) return ['C6','bg-yellow-100 text-yellow-800'];
        if (s >= 50) return ['D7','bg-orange-100 text-orange-800'];
        if (s >= 45) return ['E8','bg-orange-100 text-orange-800'];
        return ['F9','bg-red-100 text-red-800'];
    };
    document.querySelectorAll('input[data-role]').forEach(input => {
        input.addEventListener('input', () => {
            const sid = input.dataset.student;
            const cs  = parseInt(document.querySelector(`input[data-role="class"][data-student="${sid}"]`).value || 0);
            const es  = parseInt(document.querySelector(`input[data-role="exam"][data-student="${sid}"]`).value || 0);
            const tot = cs + es;
            document.querySelector(`[data-role="total"][data-student="${sid}"]`).textContent = (cs || es) ? tot : '—';
            const [g, cls] = gradeFor(tot);
            document.querySelector(`[data-role="grade"][data-student="${sid}"]`).innerHTML = (cs || es) ? `<span class="${cls} text-xs font-bold px-2 py-1 rounded">${g}</span>` : '';
        });
    });
</script>
@else
    <div class="p-10 text-center text-gray-400 bg-white border border-gray-100 shadow-sm rounded-xl">
        Select a class and subject to begin entering grades.
    </div>
@endif

@endsection
