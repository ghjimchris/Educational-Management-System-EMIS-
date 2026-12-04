@extends('layouts.admin')
@section('title', 'Parent Dashboard')
@section('portal', 'Parent Portal')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold">Welcome, {{ $guardian->first_name }}</h1>
    <p class="text-sm text-gray-500">{{ $summaries->count() }} {{ \Illuminate\Support\Str::plural('child', $summaries->count()) }} enrolled at FSHTS</p>
</div>

@if($summaries->isEmpty())
    <div class="p-10 text-center text-gray-400 bg-white border border-gray-100 shadow-sm rounded-xl">
        No children are linked to your account yet.
    </div>
@else
<div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    @foreach($summaries as $s)
        <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
            <div class="p-6 text-white bg-gradient-to-r from-blue-900 to-blue-800">
                <div class="flex items-center gap-4">
                    <div class="flex items-center justify-center text-lg font-bold rounded-full w-14 h-14 bg-white/20 backdrop-blur">
                        {{ strtoupper(substr($s['child']->first_name, 0, 1)) }}{{ strtoupper(substr($s['child']->last_name, 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="text-lg font-bold">{{ $s['child']->full_name }}</h2>
                        <p class="font-mono text-xs text-blue-100">{{ $s['child']->index_number }}</p>
                        <p class="text-xs text-blue-100 mt-0.5">{{ $s['child']->classRoom->name ?? '' }} • {{ $s['child']->programme->name ?? '' }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 border-b border-gray-100 divide-x divide-gray-100">
                <div class="p-4 text-center">
                    <div class="text-xs tracking-wider text-gray-500 uppercase">GPA</div>
                    <div class="mt-1 text-xl font-bold">{{ number_format($s['gpa'], 2) }}</div>
                </div>
                <div class="p-4 text-center">
                    <div class="text-xs tracking-wider text-gray-500 uppercase">Attendance</div>
                    <div class="mt-1 text-xl font-bold text-green-700">{{ $s['attendance'] }}%</div>
                </div>
                <div class="p-4 text-center">
                    <div class="text-xs tracking-wider text-gray-500 uppercase">Subjects</div>
                    <div class="mt-1 text-xl font-bold">{{ $s['subjects_count'] }}</div>
                </div>
            </div>

            <div class="p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase">Fee Balance</span>
                    <span class="text-lg font-bold {{ $s['balance'] > 0 ? 'text-red-600' : 'text-green-700' }}">GH₵ {{ number_format($s['balance'], 2) }}</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-1.5">
                    <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $s['fee_due'] > 0 ? ($s['fee_paid'] / $s['fee_due'] * 100) : 100 }}%"></div>
                </div>
                <div class="mt-1 text-xs text-gray-500">
                    GH₵ {{ number_format($s['fee_paid'], 2) }} paid of GH₵ {{ number_format($s['fee_due'], 2) }}
                </div>
                <a href="{{ route('parent.child', $s['child']->student_id) }}" class="block py-2 mt-4 text-sm font-medium text-center text-white bg-blue-900 rounded-lg hover:bg-blue-800">View Full Report Card →</a>
            </div>
        </div>
    @endforeach
</div>
@endif

@endsection
