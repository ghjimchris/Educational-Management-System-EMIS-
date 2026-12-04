@extends('layouts.admin')
@section('title', 'Enroll Student')
@section('portal', 'Enroll New Student')
@section('content')

<h1 class="mb-1 text-2xl font-bold">Enroll New Student</h1>
<p class="mb-6 text-sm text-gray-500">Fill in the details below. An Index Number will be auto-generated.</p>

<form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @include('admin.students._form', ['submitLabel' => 'Enroll Student'])
</form>

@endsection
