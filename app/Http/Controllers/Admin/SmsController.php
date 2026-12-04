<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Services\SmsService;
use Illuminate\Http\Request;

class SmsController extends Controller
{
    public function index()
    {
        $classes = ClassRoom::orderBy('form')->get();
        return view('admin.sms.index', compact('classes'));
    }

    public function send(Request $request, SmsService $sms)
    {
        $validated = $request->validate([
            'audience' => 'required|in:all,class,owing',
            'class_id' => 'required_if:audience,class|nullable|exists:classes,class_id',
            'message'  => 'required|string|max:320',
        ]);

        $query = Student::where('status', 'Active')->whereNotNull('guardian_phone');
        if ($validated['audience'] === 'class') {
            $query->where('class_id', $validated['class_id']);
        }
        if ($validated['audience'] === 'owing') {
            $query->whereHas('fees', fn($q) => $q->whereRaw('amount_paid < amount_due'));
        }

        $recipients = $query->pluck('guardian_phone')->unique()->toArray();

        if (empty($recipients)) {
            return back()->with('error', 'No recipients matched.');
        }

        $sent = $sms->sendBulk($recipients, $validated['message']);

        return back()->with('success', "SMS sent to {$sent} of " . count($recipients) . " recipients.");
    }
}
