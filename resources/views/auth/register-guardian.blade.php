<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guardian Registration - FSHTS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans bg-gray-50">
    <div class="max-w-2xl p-6 mx-auto">
        <div class="mb-8 text-center">
            {{-- <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 text-white bg-blue-900 rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div> --}}
            <img src="{{ asset('images/logo.jpeg') }}" alt="FSHTS" class="object-contain w-16 h-16 mx-auto mb-4">
            <h1 class="text-2xl font-bold">Guardian Registration</h1>
            <p class="mt-1 text-sm text-gray-500">Link your account to your child's record</p>
        </div>

        <form action="{{ route('guardian.register.store') }}" method="POST" class="p-8 space-y-5 bg-white border border-gray-100 shadow-sm rounded-2xl">
            @csrf

            @if($errors->any())
                <div class="px-4 py-3 text-sm text-red-800 border border-red-200 rounded-lg bg-red-50">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium">First Name <span class="text-red-500">*</span></label>
                    <input type="text" name="first_name" required value="{{ old('first_name') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Last Name <span class="text-red-500">*</span></label>
                    <input type="text" name="last_name" required value="{{ old('last_name') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium">Relationship <span class="text-red-500">*</span></label>
                    <select name="relation" required class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                        @foreach(['Father','Mother','Uncle','Aunt','Guardian','Sibling'] as $r)
                            <option value="{{ $r }}" @selected(old('relation') === $r)>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Occupation</label>
                    <input type="text" name="occupation" value="{{ old('occupation') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium">Phone <span class="text-red-500">*</span></label>
                    <input type="tel" name="phone" required value="{{ old('phone') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Home Address</label>
                <input type="text" name="address" value="{{ old('address') }}" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
            </div>

            <div class="pt-5 border-t border-gray-200">
                <div class="p-4 mb-4 border border-blue-200 rounded-lg bg-blue-50">
                    <p class="text-xs text-blue-800"><strong>Verify your child</strong> — enter their Index Number (as issued by the school).</p>
                </div>
                <label class="block mb-1 text-sm font-medium">Child's Index Number <span class="text-red-500">*</span></label>
                <input type="text" name="student_index" required value="{{ old('student_index') }}" placeholder="e.g. FSHS/2025/0142" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
            </div>

            <div class="grid grid-cols-2 gap-4 pt-5 border-t border-gray-200">
                <div>
                    <label class="block mb-1 text-sm font-medium">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required minlength="8" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Confirm <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" required minlength="8" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-900 text-white font-medium py-2.5 rounded-lg hover:bg-blue-800 text-sm">
                Create Guardian Account
            </button>

            <div class="text-sm text-center text-gray-500">
                Already registered? <a href="{{ route('login') }}" class="font-medium text-blue-800 hover:underline">Sign in</a>
            </div>
        </form>
    </div>
</body>
</html>
