@php
    $isEdit = isset($student);
@endphp

@if($errors->any())
    <div class="px-4 py-3 text-sm text-red-800 border border-red-200 rounded-lg bg-red-50">
        <strong>Fix the following:</strong>
        <ul class="mt-1 list-disc list-inside">
            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
@endif

<!-- Personal Info -->
<div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="font-bold">Personal Information</h3>
    </div>
    <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
        <div>
            <label class="block mb-1 text-sm font-medium">First Name <span class="text-red-500">*</span></label>
            <input type="text" name="first_name" value="{{ old('first_name', $student->first_name ?? '') }}" required class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">Last Name <span class="text-red-500">*</span></label>
            <input type="text" name="last_name" value="{{ old('last_name', $student->last_name ?? '') }}" required class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div class="md:col-span-2">
            <label class="block mb-1 text-sm font-medium">Other Names</label>
            <input type="text" name="other_names" value="{{ old('other_names', $student->other_names ?? '') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">Sex <span class="text-red-500">*</span></label>
            <select name="gender" required class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                @foreach(['Male','Female'] as $g)
                    <option value="{{ $g }}" @selected(old('sex', $student->gender ?? '') === $g)>{{ $g }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">Date of Birth <span class="text-red-500">*</span></label>
            <input type="date" name="date_of_birth" required value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth->format('Y-m-d') : '') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
        </div>
    </div>
</div>

<!-- Academic -->
<div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="font-bold">Academic Information</h3>
    </div>
    <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
        <div>
            <label class="block mb-1 text-sm font-medium">Programme <span class="text-red-500">*</span></label>
            <select name="programme_id" required class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                <option value="">Select Programme</option>
                @foreach($programmes as $programme)
                    <option value="{{ $programme->programme_id }}" @selected(old('programme_id', $student->programme_id ?? '') == $programme->programme_id)>{{ $programme->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">Class <span class="text-red-500">*</span></label>
            <select name="class_id" required class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->class_id }}" @selected(old('class_id', $student->class_id ?? '') == $class->class_id)>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">Residential Status <span class="text-red-500">*</span></label>
            <select name="residential_status" required class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                @foreach(['Day','Boarding'] as $status)
                    <option value="{{ $status }}" @selected(old('residential_status', $student->residential_status ?? 'Day') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">House</label>
            <select name="house" class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                <option value="">Not Applicable</option>
                @foreach(['Nkrumah','Yaa Asant.','Danquah','Busia'] as $house)
                    <option value="{{ $house }}" @selected(old('house', $student->house ?? '') === $house)>{{ $house }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">Enrollment Date</label>
            <input type="date" name="enrollment_date" value="{{ old('enrollment_date', isset($student) ? $student->enrollment_date->format('Y-m-d') : now()->format('Y-m-d')) }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">Status</label>
            <select name="status" class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                @foreach(['Active','Graduated','Withdrawn','Suspended'] as $s)
                    <option value="{{ $s }}" @selected(old('status', $student->status ?? 'Active') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<!-- Guardian -->
<div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="font-bold">Guardian Information</h3>
    </div>
    <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
        <div class="md:col-span-2">
            <label class="block mb-1 text-sm font-medium">Guardian Name <span class="text-red-500">*</span></label>
            <input type="text" name="guardian_name" required value="{{ old('guardian_name', $student->guardian_name ?? '') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">Relationship <span class="text-red-500">*</span></label>
            <select name="guardian_relation" required class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                @foreach(['Father','Mother','Uncle','Aunt','Guardian','Sibling'] as $rel)
                    <option value="{{ $rel }}" @selected(old('guardian_relation', $student->guardian_relation ?? '') === $rel)>{{ $rel }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">Phone <span class="text-red-500">*</span></label>
            <input type="tel" name="guardian_phone" required value="{{ old('guardian_phone', $student->guardian_phone ?? '') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
        </div>
    </div>
</div>

<!-- Account -->
<div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">
    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="font-bold">Portal Account</h3>
    </div>
    <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
        <div class="md:col-span-2">
            <label class="block mb-1 text-sm font-medium">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" required value="{{ old('email', $student->email ?? '') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">
                Password {{ $isEdit ? '(leave blank to keep)' : '' }}
                @unless($isEdit) <span class="text-red-500">*</span> @endunless
            </label>
            <input type="password" name="password" {{ $isEdit ? '' : 'required' }} minlength="8" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
        </div>
        <div>
            <label class="block mb-1 text-sm font-medium">Photo</label>
            <input type="file" name="photo" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-800 hover:file:bg-blue-100">
        </div>
    </div>
</div>

<div class="flex justify-end gap-3">
    <a href="{{ route('admin.students.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50">Cancel</a>
    <button type="submit" class="px-5 py-2.5 bg-blue-900 text-white rounded-lg text-sm font-medium hover:bg-blue-800">{{ $submitLabel }}</button>
</div>
