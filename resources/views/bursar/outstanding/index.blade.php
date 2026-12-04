@extends('layouts.admin')
@section('title', 'Outstanding Fees')
@section('portal', 'Bursar — Outstanding Fees')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Outstanding Fees Report</h1>
        <p class="text-sm text-gray-500">Students with unpaid balances — sorted by highest amount</p>
    </div>
</div>

<div class="grid grid-cols-2 gap-4 mb-6 md:grid-cols-4">
    @foreach($byClass as $className => $summary)
        <div class="p-4 bg-white border border-gray-100 shadow-sm rounded-xl">
            <div class="text-xs font-semibold tracking-wider text-gray-500 uppercase truncate">{{ $className }}</div>
            <div class="mt-1 text-xl font-bold text-red-600">GH₵ {{ number_format($summary['balance'], 0) }}</div>
            <div class="mt-1 text-xs text-gray-500">{{ $summary['count'] }} students owing</div>
        </div>
    @endforeach
</div>

<form method="GET" class="grid grid-cols-1 gap-3 p-4 mb-6 bg-white border border-gray-100 shadow-sm rounded-xl md:grid-cols-3">
    <select name="class_id" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
        <option value="">All Classes</option>
        @foreach($classes as $class)
            <option value="{{ $class->class_id }}" @selected($classId == $class->class_id)>{{ $class->name }}</option>
        @endforeach
    </select>
    <input type="number" name="min_balance" value="{{ $minBalance }}" min="0" step="1" placeholder="Min balance" class="px-3 py-2 text-sm border border-gray-300 rounded-lg">
    <button class="text-sm font-medium text-white bg-gray-900 rounded-lg">Filter</button>
</form>

<div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <table class="w-full text-sm text-left">
        <thead class="text-xs tracking-wider text-gray-500 uppercase bg-gray-50">
            <tr>
                <th class="px-6 py-3 font-medium">Rank</th>
                <th class="px-6 py-3 font-medium">Student</th>
                <th class="px-6 py-3 font-medium">Class</th>
                <th class="px-6 py-3 font-medium text-right">Due</th>
                <th class="px-6 py-3 font-medium text-right">Paid</th>
                <th class="px-6 py-3 font-medium text-right">Balance</th>
                <th class="px-6 py-3 font-medium">Collection Rate</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($students as $i => $row)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-mono text-gray-500">#{{ $i + 1 }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium">{{ $row['student']->full_name }}</div>
                        <div class="font-mono text-xs text-gray-500">{{ $row['student']->index_number }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-700">{{ $row['student']->classRoom->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-right">GH₵ {{ number_format($row['due'], 2) }}</td>
                    <td class="px-6 py-4 text-right text-green-700">GH₵ {{ number_format($row['paid'], 2) }}</td>
                    <td class="px-6 py-4 font-bold text-right text-red-600">GH₵ {{ number_format($row['balance'], 2) }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-24 bg-gray-100 rounded-full h-1.5">
                                <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $row['rate'] }}%"></div>
                            </div>
                            <span class="text-xs font-medium">{{ $row['rate'] }}%</span>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-6 py-10 text-center text-gray-400">No outstanding balances match your filter. 🎉</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
