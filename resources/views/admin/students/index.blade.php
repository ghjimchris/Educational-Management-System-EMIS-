@extends('layouts.admin')
@section('title', 'Students — FSHTS Admin')
@section('portal', 'Students Directory')
@section('content')

<div class="flex flex-col gap-4 mb-6 md:flex-row md:justify-between md:items-center">
    <div>
        <h1 class="text-2xl font-bold">Students Directory</h1>
        <p class="text-sm text-gray-500">{{ $students->total() }} enrolled students across all classes</p>
    </div>
    <a href="{{ route('admin.students.create') }}" class="inline-flex items-center gap-2 bg-blue-900 text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:bg-blue-800">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Enroll New Student
    </a>
</div>

<form method="GET" class="grid grid-cols-1 gap-3 p-4 mb-6 bg-white border border-gray-100 shadow-sm rounded-xl md:grid-cols-4">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name or index number" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
    <select name="class_id" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
        <option value="">All Classes</option>
        @foreach($classes as $class)
            <option value="{{ $class->class_id }}" @selected(request('class_id') == $class->class_id)>{{ $class->name }}</option>
        @endforeach
    </select>
    <select name="status" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
        <option value="">All Status</option>
        @foreach(['Active','Graduated','Withdrawn','Suspended'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
        @endforeach
    </select>
    <button class="text-sm font-medium text-white bg-gray-900 rounded-lg hover:bg-gray-800">Apply Filters</button>
</form>

<div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <table class="w-full text-sm text-left">
        <thead class="text-xs tracking-wider text-gray-500 uppercase bg-gray-50">
            <tr>
                <th class="px-6 py-3 font-medium">Index No.</th>
                <th class="px-6 py-3 font-medium">Student</th>
                <th class="px-6 py-3 font-medium">Class</th>
                <th class="px-6 py-3 font-medium">Programme</th>
                <th class="px-6 py-3 font-medium">House</th>
                <th class="px-6 py-3 font-medium">Status</th>
                <th class="px-6 py-3 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($students as $student)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-mono text-xs text-gray-700">{{ $student->index_number }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center w-8 h-8 text-xs font-bold text-blue-800 bg-blue-100 rounded-full">
                                {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-medium">{{ $student->full_name }}</div>
                                <div class="text-xs text-gray-500">{{ $student->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-700">{{ $student->classRoom->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-gray-700">{{ $student->programme->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-gray-700">{{ $student->house ?? 'Day' }}</td>
                    <td class="px-6 py-4">
                        @php
                            $tone = match($student->status) {
                                'Active'    => 'bg-green-50 text-green-700 border-green-200',
                                'Graduated' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'Withdrawn' => 'bg-gray-100 text-gray-600 border-gray-200',
                                'Suspended' => 'bg-red-50 text-red-700 border-red-200',
                            };
                        @endphp
                        <span class="{{ $tone }} text-xs font-medium px-2.5 py-1 rounded-full border">{{ $student->status }}</span>
                    </td>
                    <td class="px-6 py-4 text-right whitespace-nowrap">
                        <a href="{{ route('admin.students.show', $student) }}" class="mr-3 text-xs text-blue-800 hover:underline">View</a>
                        <a href="{{ route('admin.students.edit', $student) }}" class="mr-3 text-xs text-gray-700 hover:underline">Edit</a>
                        <form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="inline" onsubmit="return confirm('Delete this student? This cannot be undone.');">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-6 py-10 text-sm text-center text-gray-400">No students found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $students->links() }}</div>

@endsection
