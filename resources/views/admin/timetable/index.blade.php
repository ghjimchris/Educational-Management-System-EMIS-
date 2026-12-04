@extends('layouts.admin')
@section('title', 'Timetable Builder')
@section('portal', 'Admin — Timetable')
@section('content')

<h1 class="mb-1 text-2xl font-bold">Timetable Builder</h1>
<p class="mb-6 text-sm text-gray-500">Build weekly schedule per class</p>

<form method="GET" class="grid grid-cols-1 gap-3 p-4 mb-6 bg-white border border-gray-100 shadow-sm rounded-xl md:grid-cols-4">
    <select name="class_id" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
        <option value="">Select Class</option>
        @foreach($classes as $class)
            <option value="{{ $class->class_id }}" @selected($classId == $class->class_id)>{{ $class->name }}</option>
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

@if($classId)
<div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
    <div class="space-y-4 lg:col-span-3">
        @foreach($grid as $day => $entries)
            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
                <div class="flex items-center justify-between px-4 py-2 border-b border-gray-100 bg-gray-50">
                    <span class="text-sm font-semibold">{{ $day }}</span>
                    <span class="text-xs text-gray-500">{{ $entries->count() }} period(s)</span>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($entries as $entry)
                        <div class="flex items-center justify-between px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-24 font-mono text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($entry->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($entry->end_time)->format('H:i') }}
                                </div>
                                <div>
                                    <div class="text-sm font-medium">{{ $entry->subject->name }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ $entry->staff?->first_name ?? 'Unassigned' }} {{ $entry->staff?->last_name ?? '' }}
                                        {{ $entry->room ? "• {$entry->room}" : '' }}
                                    </div>
                                </div>
                            </div>
                            <form action="{{ route('admin.timetable.destroy', $entry) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Remove</button>
                            </form>
                        </div>
                    @empty
                        <div class="px-4 py-4 text-xs text-center text-gray-400">No periods scheduled</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>

    <div class="lg:col-span-1">
        <div class="sticky p-5 bg-white border border-gray-100 shadow-sm rounded-xl top-24">
            <h3 class="mb-4 font-bold">Add New Slot</h3>

            @if($errors->any())
                <div class="px-3 py-2 mb-3 text-xs text-red-800 border border-red-200 rounded-lg bg-red-50">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.timetable.store') }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="class_id" value="{{ $classId }}">
                <input type="hidden" name="academic_year" value="{{ $year }}">
                <input type="hidden" name="term" value="{{ $term }}">

                <div>
                    <label class="block mb-1 text-xs font-medium">Subject</label>
                    <select name="subject_id" required class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs bg-white">
                        <option value="">Select</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->subject_id }}">{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-1 text-xs font-medium">Teacher</label>
                    <select name="staff_id" class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs bg-white">
                        <option value="">Unassigned</option>
                        @foreach($staff as $s)
                            <option value="{{ $s->staff_id }}">{{ $s->first_name }} {{ $s->last_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-1 text-xs font-medium">Day</label>
                    <select name="day_of_week" required class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs bg-white">
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday'] as $d)
                            <option value="{{ $d }}">{{ $d }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block mb-1 text-xs font-medium">Start</label>
                        <input type="time" name="start_time" required class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs">
                    </div>
                    <div>
                        <label class="block mb-1 text-xs font-medium">End</label>
                        <input type="time" name="end_time" required class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs">
                    </div>
                </div>

                <div>
                    <label class="block mb-1 text-xs font-medium">Room</label>
                    <input type="text" name="room" placeholder="e.g. Lab 2" class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs">
                </div>

                <button type="submit" class="w-full py-2 text-xs font-medium text-white bg-blue-900 rounded-lg hover:bg-blue-800">Add Slot</button>
            </form>
        </div>
    </div>
</div>
@else
    <div class="p-10 text-center text-gray-400 bg-white border border-gray-100 shadow-sm rounded-xl">
        Select a class to build its timetable.
    </div>
@endif

@endsection
