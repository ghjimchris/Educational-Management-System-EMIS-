<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FSHTS Portal')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/jpeg" href="{{ asset('favicon.jpeg') }}">
</head>
<body class="flex flex-col min-h-screen font-sans text-gray-900 bg-gray-50">

    @php
        $currentUser = auth()->user() ?? auth('guardian')->user();
        $isStaff     = auth()->check();
        $isGuardian  = auth('guardian')->check();
        $role        = $currentUser->role ?? ($isGuardian ? 'parent' : 'guest');
        $initials    = strtoupper(
            substr($currentUser->first_name ?? 'U', 0, 1) .
            substr($currentUser->last_name ?? '', 0, 1)
        );
    @endphp

    <nav class="sticky top-0 z-40 flex items-center justify-between px-6 py-3 bg-white border-b border-gray-200">
        <div class="flex items-center gap-3">
            {{-- <div class="flex items-center justify-center text-xs font-bold text-white bg-blue-900 rounded-lg w-9 h-9">FS</div> --}}
            <img src="{{ asset('images/logo.jpeg') }}" alt="FSHTS Logo" class="object-contain w-10 h-10">
            <div class="hidden sm:block">
                <h1 class="text-sm font-bold text-gray-900">Forces Senior High Technical School</h1>
                <p class="text-xs text-gray-500">@yield('portal', 'Admin Portal')</p>
            </div>

            <div class="items-center hidden gap-1 ml-6 md:flex">
                @if($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-gray-100 font-medium' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.students.index') }}" class="text-sm text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.students.*') ? 'bg-gray-100 font-medium' : '' }}">Students</a>
                    <a href="{{ route('admin.admissions.index') }}" class="text-sm text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.admissions.*') ? 'bg-gray-100 font-medium' : '' }}">Admissions</a>
                    <a href="{{ route('admin.timetable.index') }}" class="text-sm text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.timetable.*') ? 'bg-gray-100 font-medium' : '' }}">Timetable</a>
                    <a href="{{ route('admin.sms.index') }}" class="text-sm text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.sms.*') ? 'bg-gray-100 font-medium' : '' }}">SMS</a>
                @endif

                @if($role === 'teacher')
                    <a href="{{ route('teacher.attendance.index') }}" class="text-sm text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded-lg {{ request()->routeIs('teacher.attendance.*') ? 'bg-gray-100 font-medium' : '' }}">Attendance</a>
                    <a href="{{ route('teacher.grades.index') }}" class="text-sm text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded-lg {{ request()->routeIs('teacher.grades.*') ? 'bg-gray-100 font-medium' : '' }}">Grades</a>
                @endif

                @if($role === 'bursar')
                    <a href="{{ route('bursar.payments.index') }}" class="text-sm text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded-lg {{ request()->routeIs('bursar.payments.*') ? 'bg-gray-100 font-medium' : '' }}">Payments</a>
                    <a href="{{ route('bursar.outstanding.index') }}" class="text-sm text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded-lg {{ request()->routeIs('bursar.outstanding.*') ? 'bg-gray-100 font-medium' : '' }}">Outstanding</a>
                @endif

                @if($role === 'parent')
                    <a href="{{ route('parent.dashboard') }}" class="text-sm text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded-lg {{ request()->routeIs('parent.dashboard') ? 'bg-gray-100 font-medium' : '' }}">My Children</a>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-4">
            @if($currentUser)
                <div class="hidden text-right md:block">
                    <div class="text-xs font-bold text-gray-900">{{ $currentUser->first_name ?? '' }} {{ $currentUser->last_name ?? '' }}</div>
                    <div class="text-xs text-gray-500 capitalize">{{ $role }}</div>
                </div>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-center text-xs font-bold text-white bg-blue-900 rounded-full w-9 h-9 hover:ring-2 hover:ring-blue-300">{{ $initials }}</button>
                    <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 z-50 w-48 py-1 mt-2 bg-white border border-gray-100 rounded-lg shadow-lg">
                        <div class="px-4 py-2 border-b border-gray-100">
                            <div class="text-xs font-medium text-gray-900 truncate">{{ $currentUser->email ?? '' }}</div>
                            <div class="text-[10px] text-gray-500 capitalize">{{ $role }}</div>
                        </div>
                        @if($isStaff)
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-50">Sign out</button>
                            </form>
                        @endif
                        @if($isGuardian)
                            <form method="POST" action="{{ route('parent.logout') }}">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-50">Sign out</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </nav>

    @if(session('success'))
        <div class="w-full px-6 mx-auto mt-4 max-w-7xl">
            <div class="flex items-start gap-2 px-4 py-3 text-sm text-green-800 border border-green-200 rounded-lg bg-green-50">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="w-full px-6 mx-auto mt-4 max-w-7xl">
            <div class="flex items-start gap-2 px-4 py-3 text-sm text-red-800 border border-red-200 rounded-lg bg-red-50">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="w-full px-6 mx-auto mt-4 max-w-7xl">
            <div class="px-4 py-3 text-sm text-red-800 border border-red-200 rounded-lg bg-red-50">
                <strong class="block mb-1">Please fix the following:</strong>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="flex-1 w-full p-6 mx-auto max-w-7xl">
        @yield('content')
    </main>

    <footer class="flex flex-col items-center justify-between px-6 py-6 mt-8 text-xs text-gray-500 border-t border-gray-200 md:flex-row">
        <div class="flex items-center gap-2 mb-3 md:mb-0">
            {{-- <div class="w-5 h-5 bg-blue-900 rounded flex items-center justify-center text-white text-[8px] font-bold">FS</div> --}}
            <img src="{{ asset('images/logo.jpeg') }}" alt="FSHTS" class="object-contain w-5 h-5">
            <span class="font-semibold text-gray-700">Forces Senior High Technical School</span>
            <span>• Knowledge, Discipline, Service</span>
        </div>
        <div>© {{ date('Y') }} Ghana Armed Forces Education Directorate. All rights reserved.</div>
    </footer>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</body>
</html>
