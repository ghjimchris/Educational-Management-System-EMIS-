@extends('pdf.layout')
@section('title', 'Receipt ' . $fee->receipt_number)
@section('doc-type', 'Official Payment Receipt')
@section('doc-id', $fee->receipt_number)

@section('content')

<table style="margin-bottom: 20px;">
    <tr>
        <td style="width: 60%; vertical-align: top;">
            <div style="font-size: 9px; color: #888; text-transform: uppercase; letter-spacing: 1px;">Received From</div>
            <div style="font-size: 14px; font-weight: bold; color: #0B1B3D; margin-top: 4px;">{{ $fee->student->full_name }}</div>
            <div style="font-size: 10px; color: #666; margin-top: 3px;">
                Index: <span style="font-family: monospace;">{{ $fee->student->index_number }}</span>
            </div>
            <div style="font-size: 10px; color: #666;">
                {{ $fee->student->classRoom->name ?? '' }} • {{ $fee->student->programme->name ?? '' }}
            </div>
        </td>
        <td style="width: 40%; text-align: right; vertical-align: top;">
            <div style="font-size: 9px; color: #888; text-transform: uppercase; letter-spacing: 1px;">Payment Date</div>
            <div style="font-size: 12px; font-weight: bold;">{{ \Carbon\Carbon::parse($fee->payment_date)->format('d M Y') }}</div>
            <div style="font-size: 9px; color: #888; text-transform: uppercase; letter-spacing: 1px; margin-top: 8px;">Method</div>
            <div style="font-size: 12px; font-weight: bold;">{{ $fee->payment_method }}</div>
        </td>
    </tr>
</table>

<table style="margin-bottom: 20px;">
    <thead>
        <tr>
            <th>Description</th>
            <th class="text-right">Amount</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
                <div style="font-weight: bold;">{{ $fee->fee_type }}</div>
                <div style="font-size: 9px; color: #666; margin-top: 2px;">{{ $fee->academic_year }} • {{ $fee->term }}</div>
            </td>
            <td class="text-right" style="font-weight: bold; font-size: 14px;">GH₵ {{ number_format($fee->amount_paid, 2) }}</td>
        </tr>
    </tbody>
</table>

<table style="margin-bottom: 20px; background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 6px;">
    <tr>
        <td style="width: 50%; padding: 14px;">
            <div style="font-size: 9px; color: #1E40AF; text-transform: uppercase; letter-spacing: 1px;">Total Paid</div>
            <div style="font-size: 22px; font-weight: bold; color: #0B1B3D; margin-top: 4px;">GH₵ {{ number_format($fee->amount_paid, 2) }}</div>
        </td>
        <td style="width: 50%; padding: 14px; text-align: right; border-left: 1px solid #BFDBFE;">
            <div style="font-size: 9px; color: #1E40AF; text-transform: uppercase; letter-spacing: 1px;">Remaining Balance</div>
            <div style="font-size: 16px; font-weight: bold; color: {{ ($fee->amount_due - $fee->amount_paid) > 0 ? '#DC2626' : '#065F46' }}; margin-top: 4px;">
                GH₵ {{ number_format($fee->amount_due - $fee->amount_paid, 2) }}
            </div>
        </td>
    </tr>
</table>

<div style="font-size: 10px; color: #666;">
    <div style="margin-bottom: 4px;"><span style="color: #888;">Total Billed:</span> GH₵ {{ number_format($fee->amount_due, 2) }}</div>
    <div style="margin-bottom: 4px;"><span style="color: #888;">Payment Reference:</span> {{ $fee->receipt_number }}</div>
    <div><span style="color: #888;">Recorded By:</span> {{ $fee->recordedBy->first_name ?? 'System' }} {{ $fee->recordedBy->last_name ?? '' }}</div>
</div>

<div class="signature">
    <div class="left"><div class="signature-line">Bursar's Signature</div></div>
    <div class="right"><div class="signature-line">Official School Stamp</div></div>
</div>

@endsection
