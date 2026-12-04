<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt {{ $fee->receipt_number }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-6 font-sans text-gray-900 bg-gray-50">
    <div class="max-w-2xl p-8 mx-auto bg-white border border-gray-100 shadow-sm rounded-xl">
        <div class="flex items-start justify-between pb-4 mb-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center w-10 h-10 text-xs font-bold text-white bg-blue-900 rounded-lg">FS</div>
                <div>
                    <h1 class="font-bold">Forces Senior High Technical School</h1>
                    <p class="text-xs text-gray-500">Burma Camp • Knowledge, Discipline, Service</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-xs text-gray-500">Receipt No.</div>
                <div class="font-mono font-bold text-blue-900">{{ $fee->receipt_number }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
            <div>
                <div class="mb-1 text-xs tracking-wider text-gray-500 uppercase">Student</div>
                <div class="font-bold">{{ $fee->student->full_name }}</div>
                <div class="font-mono text-xs text-gray-500">{{ $fee->student->index_number }}</div>
            </div>
            <div class="text-right">
                <div class="mb-1 text-xs tracking-wider text-gray-500 uppercase">Payment Date</div>
                <div class="font-bold">{{ \Carbon\Carbon::parse($fee->payment_date)->format('d M Y') }}</div>
            </div>
        </div>

        <table class="w-full mb-6 text-sm">
            <thead class="text-xs text-gray-500 uppercase bg-gray-50">
                <tr>
                    <th class="px-4 py-2 font-medium text-left">Description</th>
                    <th class="px-4 py-2 font-medium text-right">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr>
                    <td class="px-4 py-3">
                        <div class="font-medium">{{ $fee->fee_type }}</div>
                        <div class="text-xs text-gray-500">{{ $fee->academic_year }} • {{ $fee->term }} • {{ $fee->payment_method }}</div>
                    </td>
                    <td class="px-4 py-3 font-bold text-right">GH₵ {{ number_format($fee->amount_paid, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="flex items-center justify-between p-4 mb-6 border border-blue-200 rounded-lg bg-blue-50">
            <div>
                <div class="text-xs tracking-wider text-blue-800 uppercase">Total Paid</div>
                <div class="text-2xl font-bold text-blue-900">GH₵ {{ number_format($fee->amount_paid, 2) }}</div>
            </div>
            <div class="text-right">
                <div class="text-xs tracking-wider text-blue-800 uppercase">Remaining Balance</div>
                <div class="text-lg font-bold text-red-600">GH₵ {{ number_format($fee->amount_due - $fee->amount_paid, 2) }}</div>
            </div>
        </div>

        <div class="mb-6 text-xs text-gray-500">
            Recorded by: <span class="font-medium text-gray-700">{{ $fee->recordedBy->first_name ?? 'System' }} {{ $fee->recordedBy->last_name ?? '' }}</span>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
            <button onclick="window.print()" class="px-4 py-2 text-sm font-medium border border-gray-300 rounded-lg hover:bg-gray-50">Print</button>
            <a href="{{ route('bursar.payments.index') }}" class="px-4 py-2 text-sm font-medium text-white bg-blue-900 rounded-lg hover:bg-blue-800">Done</a>
        </div>
    </div>
</body>
</html>
