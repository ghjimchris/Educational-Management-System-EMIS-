@extends('layouts.admin')
@section('title', 'Edit Student')
@section('portal', 'Edit Student Record')
@section('content')

<h1 class="mb-1 text-2xl font-bold">Edit Student</h1>
<p class="mb-6 text-sm text-gray-500">
    Editing <span class="font-mono font-semibold text-gray-700">{{ $student->index_number }}</span> — {{ $student->full_name }}
</p>

<form action="{{ route('admin.students.update', $student) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')
    @include('admin.students._form', ['submitLabel' => 'Save Changes'])
</form>

@endsection
