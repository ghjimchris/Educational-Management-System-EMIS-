@extends('layouts.admin')
@section('title', 'Payments — Bursar')
@section('portal', 'Bursar Portal — Payments')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Payments Ledger</h1>
        <p class="text-sm text-gray-500">Record and view all fee payments</p>
    </div>
    <a href="{{ route('bursar.payments.create') }}" class="bg-blue-900 text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:bg-blue-800 flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Record Payment
    </a>
</div>

<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
    <div class="p-5 bg-white border border-gray-100 shadow-sm rounded-xl">
        <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase">Total Billed</span>
        <div class="mt-1 text-2xl font-bold">GH₵ {{ number_format($totals['billed'], 2) }}</div>
    </div>
    <div class="p-5 bg-white border border-gray-100 shadow-sm rounded-xl">
        <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase">Total Paid</span>
        <div class="mt-1 text-2xl font-bold text-green-700">GH₵ {{ number_format($totals['paid'], 2) }}</div>
    </div>
    <div class="p-5 bg-white border border-gray-100 shadow-sm rounded-xl">
        <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase">Outstanding</span>
        <div class="mt-1 text-2xl font-bold text-red-600">GH₵ {{ number_format($totals['balance'], 2) }}</div>
    </div>
</div>

<form method="GET" class="grid grid-cols-1 gap-3 p-4 mb-6 bg-white border border-gray-100 shadow-sm rounded-xl md:grid-cols-3">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search student or index no." class="px-3 py-2 text-sm border border-gray-300 rounded-lg md:col-span-2">
    <select name="status" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
        <option value="">All Balances</option>
        <option value="paid" @selected(request('status') === 'paid')>Fully Paid</option>
        <option value="owing" @selected(request('status') === 'owing')>Owing</option>
    </select>
    <button class="text-sm font-medium text-white bg-gray-900 rounded-lg md:col-span-3">Apply</button>
</form>

<div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <table class="w-full text-sm text-left">
        <thead class="text-xs tracking-wider text-gray-500 uppercase bg-gray-50">
            <tr>
                <th class="px-6 py-3 font-medium">Receipt</th>
                <th class="px-6 py-3 font-medium">Student</th>
                <th class="px-6 py-3 font-medium">Fee Type</th>
                <th class="px-6 py-3 font-medium text-right">Due</th>
                <th class="px-6 py-3 font-medium text-right">Paid</th>
                <th class="px-6 py-3 font-medium text-right">Balance</th>
                <th class="px-6 py-3 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($fees as $fee)
                @php $balance = $fee->amount_due - $fee->amount_paid; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-mono text-xs">{{ $fee->receipt_number ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium">{{ $fee->student->full_name ?? '—' }}</div>
                        <div class="font-mono text-xs text-gray-500">{{ $fee->student->index_number ?? '' }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-700">{{ $fee->fee_type }}</td>
                    <td class="px-6 py-4 text-right">GH₵ {{ number_format($fee->amount_due, 2) }}</td>
                    <td class="px-6 py-4 font-medium text-right text-green-700">GH₵ {{ number_format($fee->amount_paid, 2) }}</td>
                    <td class="px-6 py-4 text-right font-bold {{ $balance > 0 ? 'text-red-600' : 'text-green-700' }}">
                        GH₵ {{ number_format($balance, 2) }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($fee->receipt_number)
                            <a href="{{ route('bursar.payments.receipt', $fee) }}" class="text-xs text-blue-800 hover:underline">View Receipt</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-6 py-10 text-center text-gray-400">No payment records.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $fees->links() }}</div>

@endsection
