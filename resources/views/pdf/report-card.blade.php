@extends('pdf.layout')
@section('title', 'Report Card — ' . $student->full_name)
@section('doc-type', 'Term Report Card')
@section('doc-id', $term . ' • ' . $academicYear)

@section('content')

<table style="margin-bottom: 20px;">
    <tr>
        <td style="width: 65%; vertical-align: top;">
            <div style="font-size: 16px; font-weight: bold; color: #0B1B3D;">{{ $student->full_name }}</div>
            <div style="font-size: 10px; color: #666; margin-top: 3px;">
                Index: <span style="font-family: monospace;">{{ $student->index_number }}</span> •
                {{ $student->classRoom->name ?? '' }} • {{ $student->programme->name ?? '' }}
            </div>
        </td>
        <td style="width: 35%; text-align: right; vertical-align: top;">
            <div style="font-size: 9px; color: #888; text-transform: uppercase; letter-spacing: 1px;">Academic Year</div>
            <div style="font-size: 12px; font-weight: bold; margin-top: 2px;">{{ $academicYear }}</div>
            <div style="font-size: 9px; color: #888; text-transform: uppercase; letter-spacing: 1px; margin-top: 8px;">Term</div>
            <div style="font-size: 12px; font-weight: bold;">{{ $term }}</div>
        </td>
    </tr>
</table>

<div class="summary-grid">
    <div class="col">
        <div class="label">Term GPA</div>
        <div class="value">{{ number_format($gpa, 2) }}</div>
    </div>
    <div class="col">
        <div class="label">Position in Class</div>
        <div class="value">{{ $position }}<span style="font-size: 11px; color: #888;"> / {{ $classSize }}</span></div>
    </div>
    <div class="col">
        <div class="label">Attendance</div>
        <div class="value">{{ $attendanceRate }}%</div>
    </div>
</div>

<table style="margin-bottom: 20px;">
    <thead>
        <tr>
            <th>Subject</th>
            <th class="text-center">Class (/30)</th>
            <th class="text-center">Exam (/70)</th>
            <th class="text-center">Total (/100)</th>
            <th class="text-center">Grade</th>
            <th>Remark</th>
        </tr>
    </thead>
    <tbody>
        @foreach($results as $r)
            <tr>
                <td style="font-weight: bold;">{{ $r->subject->name }}</td>
                <td class="text-center">{{ $r->class_score }}</td>
                <td class="text-center">{{ $r->exam_score }}</td>
                <td class="text-center" style="font-weight: bold;">{{ $r->total_score }}</td>
                <td class="text-center">
                    <span class="badge {{ $r->grade === 'A1' ? 'badge-green' : (in_array($r->grade, ['B2','B3']) ? 'badge-blue' : 'badge-yellow') }}">
                        {{ $r->grade }}
                    </span>
                </td>
                <td>{{ $r->remarks }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div style="background: #F9FAFB; padding: 12px; border-left: 3px solid #0B1B3D; margin-bottom: 20px;">
    <div style="font-size: 9px; color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Form Master's Remark</div>
    <div style="font-size: 11px; font-style: italic;">"{{ $formMasterRemark }}"</div>
</div>

<div class="signature">
    <div class="left"><div class="signature-line">Form Master's Signature</div></div>
    <div class="right"><div class="signature-line">Headmaster's Signature</div></div>
</div>

@endsection
