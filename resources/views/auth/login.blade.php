<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In — FSHTS Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col items-center justify-start min-h-screen px-4 pt-12 font-sans text-gray-900 bg-gray-50">

    {{-- ============ HEADER ============ --}}
    <div class="mb-8 text-center">
        <img src="{{ asset('images/logo.jpeg') }}"
             alt="FSHTS Logo"
             class="object-contain w-16 h-16 mx-auto mb-4">

        <h1 class="text-2xl font-bold text-blue-900 md:text-3xl">
            Forces Senior High Technical School
        </h1>
        <p class="text-xs font-semibold text-blue-700 tracking-[0.3em] mt-2">
            KNOWLEDGE &bull; SERVICE &bull; DISCIPLINE
        </p>
    </div>

    {{-- ============ CARD ============ --}}
    <div class="w-full max-w-md p-8 bg-white border border-gray-100 shadow-sm rounded-2xl">

        <h2 class="text-xl font-bold text-gray-900">Welcome back</h2>
        <p class="mt-1 mb-6 text-sm text-gray-500">
            Sign in to the FSHTS academic &amp; administrative portal
        </p>

        {{-- Global error messages --}}
        @if ($errors->any())
            <div class="px-3 py-2 mb-4 text-xs text-red-800 border border-red-200 rounded-lg bg-red-50">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('status'))
            <div class="px-3 py-2 mb-4 text-xs text-green-800 border border-green-200 rounded-lg bg-green-50">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="login-form">
            @csrf

            {{-- ============ ROLE SELECTOR ============ --}}
            <div class="mb-5">
                <label class="block mb-2 text-xs font-semibold tracking-wider text-gray-700 uppercase">
                    Select Account Role
                </label>
                <div class="grid grid-cols-4 gap-2" id="role-selector">
                    @foreach ([
                        'admin'   => ['label' => 'Admin',   'icon' => 'shield'],
                        'teacher' => ['label' => 'Teacher', 'icon' => 'board'],
                        'student' => ['label' => 'Student', 'icon' => 'cap'],
                        'parent'  => ['label' => 'Parent',  'icon' => 'users'],
                    ] as $value => $meta)
                        <label class="cursor-pointer">
                            <input type="radio"
                                   name="role"
                                   value="{{ $value }}"
                                   class="sr-only peer"
                                   @checked(old('role', 'admin') === $value)>
                            <div class="flex flex-col items-center justify-center py-3 text-gray-500 transition border border-gray-200 rounded-lg peer-checked:border-blue-900 peer-checked:bg-blue-900 peer-checked:text-white hover:bg-gray-50 peer-checked:hover:bg-blue-900">
                                @switch($meta['icon'])
                                    @case('shield')
                                        <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                        </svg>
                                        @break
                                    @case('board')
                                        <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                        @break
                                    @case('cap')
                                        <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                        </svg>
                                        @break
                                    @case('users')
                                        <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        @break
                                @endswitch
                                <span class="text-[11px] font-semibold">{{ $meta['label'] }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- ============ USER ID ============ --}}
            <div class="mb-4">
                <label for="user_id" class="block mb-1 text-sm font-medium text-gray-700">
                    User ID / Index number
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"></path>
                        </svg>
                    </span>
                    <input type="text"
                           id="user_id"
                           name="user_id"
                           value="{{ old('user_id') }}"
                           required
                           autofocus
                           placeholder="e.g. FSHS/2024/0142 or email"
                           class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg text-sm
                                  focus:ring-2 focus:ring-blue-800 focus:border-blue-800 placeholder-gray-400">
                </div>
            </div>

            {{-- ============ PASSWORD ============ --}}
            <div class="mb-4">
                <label for="password" class="block mb-1 text-sm font-medium text-gray-700">
                    Password
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </span>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                           class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg text-sm
                                  focus:ring-2 focus:ring-blue-800 focus:border-blue-800">
                    <button type="button"
                            onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600">
                        <svg id="eye-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        <svg id="eye-closed" class="hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- ============ CAPTCHA ============ --}}
            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium text-gray-700">Security check</label>

                <div class="flex items-center gap-2 mb-2">
                    <div id="captcha-display"
                         class="flex-1 bg-gray-900 text-white font-mono tracking-[0.6em] text-lg
                                py-3 px-4 rounded-lg text-center select-none"
                         style="background-image: radial-gradient(circle, #333 1px, transparent 1px); background-size: 8px 8px; letter-spacing: 0.6em;">
                        {{ $captcha ?? '-----' }}
                    </div>
                    <button type="button"
                            onclick="refreshCaptcha()"
                            class="p-2.5 border border-gray-300 rounded-lg hover:bg-gray-50"
                            title="New code">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </button>
                </div>

                <input type="text"
                       name="captcha"
                       id="captcha"
                       required
                       autocomplete="off"
                       maxlength="6"
                       placeholder="TYPE THE CHARACTERS ABOVE"
                       class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm uppercase tracking-wider
                              focus:ring-2 focus:ring-blue-800 focus:border-blue-800 placeholder-gray-400">
            </div>

            {{-- ============ SUBMIT ============ --}}
            <button type="submit"
                    class="flex items-center justify-center w-full gap-2 py-3 text-sm font-medium text-white transition bg-blue-900 rounded-lg hover:bg-blue-800 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Sign in
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
            </button>
        </form>

        {{-- ============ FOOTER LINKS ============ --}}
        <div class="mt-6 text-xs text-center text-gray-500">
            Forgot password?
            <a href="#" class="font-medium text-blue-800 hover:underline">
                Contact the school ICT office
            </a>
        </div>
    </div>

    {{-- ============ BOTTOM INFO ============ --}}
    <div class="max-w-md mt-8 mb-4 text-xs leading-relaxed text-center text-gray-400">
        <p>Forces Senior High Technical School &bull; Accredited by Ghana Education Service (GES)</p>
        <p class="mt-1">&copy; {{ date('Y') }} Forces Senior High Technical School. All Rights Reserved.</p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const open = document.getElementById('eye-open');
            const closed = document.getElementById('eye-closed');
            if (input.type === 'password') {
                input.type = 'text';
                open.classList.add('hidden');
                closed.classList.remove('hidden');
            } else {
                input.type = 'password';
                open.classList.remove('hidden');
                closed.classList.add('hidden');
            }
        }

        function refreshCaptcha() {
            fetch('{{ route('captcha.refresh') }}', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                document.getElementById('captcha-display').textContent = data.code;
                document.getElementById('captcha').value = '';
                document.getElementById('captcha').focus();
            });
        }
    </script>
</body>
</html>
