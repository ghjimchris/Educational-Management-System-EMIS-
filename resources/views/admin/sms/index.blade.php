@extends('layouts.admin')
@section('title', 'Send SMS')
@section('portal', 'Admin — SMS Broadcast')
@section('content')

<h1 class="mb-1 text-2xl font-bold">Send SMS to Parents</h1>
<p class="mb-6 text-sm text-gray-500">Broadcast a message to parents' mobile numbers</p>

@if($errors->any())
    <div class="px-4 py-3 mb-6 text-sm text-red-800 border border-red-200 rounded-lg bg-red-50">
        {{ $errors->first() }}
    </div>
@endif

<form action="{{ route('admin.sms.send') }}" method="POST" class="max-w-3xl space-y-6">
    @csrf

    <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
        <h3 class="mb-4 font-bold">Audience</h3>
        <div class="space-y-3">
            <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer has-[:checked]:border-blue-800 has-[:checked]:bg-blue-50">
                <input type="radio" name="audience" value="all" checked class="text-blue-800">
                <div>
                    <div class="text-sm font-medium">All Parents</div>
                    <div class="text-xs text-gray-500">Send to every active student's guardian</div>
                </div>
            </label>
            <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer has-[:checked]:border-blue-800 has-[:checked]:bg-blue-50">
                <input type="radio" name="audience" value="class" class="text-blue-800">
                <div class="flex-1">
                    <div class="text-sm font-medium">Specific Class</div>
                    <select name="class_id" class="mt-2 w-full px-3 py-1.5 border border-gray-300 rounded text-sm bg-white">
                        <option value="">Select class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->class_id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
            </label>
            <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer has-[:checked]:border-blue-800 has-[:checked]:bg-blue-50">
                <input type="radio" name="audience" value="owing" class="text-blue-800">
                <div>
                    <div class="text-sm font-medium">Parents with Outstanding Fees</div>
                    <div class="text-xs text-gray-500">Only guardians of students with a balance</div>
                </div>
            </label>
        </div>
    </div>

    <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
        <h3 class="mb-4 font-bold">Message</h3>
        <textarea name="message" rows="5" required maxlength="320" id="sms-message" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" placeholder="Type your message here..."></textarea>
        <div class="flex justify-between mt-2 text-xs">
            <span class="text-gray-500">160 characters = 1 SMS. Longer = multiple credits.</span>
            <span class="font-medium"><span id="char-count">0</span>/320</span>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50">Cancel</a>
        <button type="submit" class="px-5 py-2.5 bg-blue-900 text-white rounded-lg text-sm font-medium hover:bg-blue-800 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            Send SMS
        </button>
    </div>
</form>

<script>
    const msg = document.getElementById('sms-message');
    const count = document.getElementById('char-count');
    msg.addEventListener('input', () => count.textContent = msg.value.length);
</script>

@endsection
