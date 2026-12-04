@extends('layouts.admin')
@section('title', 'Admissions Queue')
@section('portal', 'Admin — Admissions')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold">Admissions Queue</h1>
    <p class="text-sm text-gray-500">Review and approve new student applications</p>
</div>

<div class="flex gap-2 mb-6">
    @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
        <a href="{{ route('admin.admissions.index', ['status' => $key]) }}"
           class="px-4 py-2 rounded-lg text-sm font-medium {{ $status === $key ? 'bg-blue-900 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
            {{ $label }}
            <span class="ml-1 text-xs {{ $status === $key ? 'text-blue-200' : 'text-gray-400' }}">{{ $counts[$key] }}</span>
        </a>
    @endforeach
</div>

<div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <table class="w-full text-sm text-left">
        <thead class="text-xs tracking-wider text-gray-500 uppercase bg-gray-50">
            <tr>
                <th class="px-6 py-3 font-medium">Applicant</th>
                <th class="px-6 py-3 font-medium">Class / Programme</th>
                <th class="px-6 py-3 font-medium">Guardian</th>
                <th class="px-6 py-3 font-medium">Submitted</th>
                <th class="px-6 py-3 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($applicants as $app)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center w-8 h-8 text-xs font-bold text-blue-800 bg-blue-100 rounded-full">
                                {{ strtoupper(substr($app->first_name, 0, 1)) }}{{ strtoupper(substr($app->last_name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-medium">{{ $app->full_name }}</div>
                                <div class="font-mono text-xs text-gray-500">{{ $app->index_number }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-gray-700">{{ $app->classRoom->name ?? '—' }}</div>
                        <div class="text-xs text-gray-500">{{ $app->programme->name ?? '' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-gray-700">{{ $app->guardian_name }}</div>
                        <div class="text-xs text-gray-500">{{ $app->guardian_phone }}</div>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-500">{{ $app->created_at->format('d M Y, g:i A') }}</td>
                    <td class="px-6 py-4 text-right whitespace-nowrap">
                        <a href="{{ route('admin.admissions.show', $app) }}" class="mr-3 text-xs text-blue-800 hover:underline">Review</a>
                        @if($status === 'pending')
                            <form action="{{ route('admin.admissions.approve', $app) }}" method="POST" class="inline">
                                @csrf
                                <button class="mr-3 text-xs font-medium text-green-700 hover:underline">Approve</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">No {{ $status }} applications.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $applicants->links() }}</div>

@endsection
