@extends('layouts.admin')
@section('title', 'Record Payment')
@section('portal', 'Bursar Portal — Record Payment')
@section('content')

<h1 class="mb-1 text-2xl font-bold">Record Payment</h1>
<p class="mb-6 text-sm text-gray-500">Enter fee payment details — a receipt will be generated automatically.</p>

@if($errors->any())
    <div class="px-4 py-3 mb-6 text-sm text-red-800 border border-red-200 rounded-lg bg-red-50">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('bursar.payments.store') }}" method="POST" class="space-y-6">
    @csrf

    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
        <div class="px-6 py-4 border-b border-gray-100"><h3 class="font-bold">Student</h3></div>
        <div class="p-6">
            <label class="block mb-1 text-sm font-medium">Select Student <span class="text-red-500">*</span></label>
            <select name="student_id" required class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                <option value="">— Choose a student —</option>
                @foreach($students as $s)
                    <option value="{{ $s->student_id }}" @selected(old('student_id') == $s->student_id)>
                        {{ $s->index_number }} — {{ $s->full_name }} ({{ $s->classRoom->name ?? 'No class' }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
        <div class="px-6 py-4 border-b border-gray-100"><h3 class="font-bold">Payment Details</h3></div>
        <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
            <div>
                <label class="block mb-1 text-sm font-medium">Fee Type <span class="text-red-500">*</span></label>
                <select name="fee_type" required class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                    @foreach(['Tuition','Boarding','PTA Dues','Examination','Uniform','Books','Other'] as $type)
                        <option value="{{ $type }}" @selected(old('fee_type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium">Amount (GH₵) <span class="text-red-500">*</span></label>
                <input type="number" name="amount_paid" step="0.01" min="0.01" required value="{{ old('amount_paid') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium">Payment Method <span class="text-red-500">*</span></label>
                <select name="payment_method" required class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                    @foreach(['Cash','MTN MoMo','Vodafone Cash','Bank deposit','Cheque'] as $method)
                        <option value="{{ $method }}" @selected(old('payment_method') === $method)>{{ $method }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium">Payment Date <span class="text-red-500">*</span></label>
                <input type="date" name="payment_date" required value="{{ old('payment_date', now()->format('Y-m-d')) }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium">Academic Year <span class="text-red-500">*</span></label>
                <input type="text" name="academic_year" required value="{{ old('academic_year', '2026/2027') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium">Term <span class="text-red-500">*</span></label>
                <select name="term" required class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                    @foreach(['Term 1','Term 2','Term 3'] as $term)
                        <option value="{{ $term }}" @selected(old('term', 'Term 1') === $term)>{{ $term }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block mb-1 text-sm font-medium">Remarks (Optional)</label>
                <textarea name="remarks" rows="2" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">{{ old('remarks') }}</textarea>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('bursar.payments.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50">Cancel</a>
        <button type="submit" class="px-5 py-2.5 bg-blue-900 text-white rounded-lg text-sm font-medium hover:bg-blue-800">Record Payment & Generate Receipt</button>
    </div>
</form>

@endsection
