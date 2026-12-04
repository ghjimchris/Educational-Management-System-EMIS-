<?php

namespace App\Http\Controllers\Bursar;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Fee;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Fee::with('student.classRoom');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('student', function ($w) use ($q) {
                $w->where('first_name', 'like', "%{$q}%")
                  ->orWhere('last_name', 'like', "%{$q}%")
                  ->orWhere('index_number', 'like', "%{$q}%");
            });
        }
        if ($request->filled('status')) {
            $request->status === 'paid'
                ? $query->whereRaw('amount_paid >= amount_due')
                : $query->whereRaw('amount_paid < amount_due');
        }

        $fees = $query->latest('fee_id')->paginate(15)->withQueryString();

        $totals = [
            'billed'  => Fee::sum('amount_due'),
            'paid'    => Fee::sum('amount_paid'),
        ];
        $totals['balance'] = $totals['billed'] - $totals['paid'];

        return view('bursar.payments.index', compact('fees', 'totals'));
    }

    public function create()
    {
        $students = Student::where('status', 'Active')->orderBy('last_name')->get();
        return view('bursar.payments.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'     => 'required|exists:students,student_id',
            'fee_type'       => 'required|string|max:50',
            'amount_paid'    => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:Cash,MTN MoMo,Telecel Cash,Bank deposit,Cheque',
            'payment_date'   => 'required|date',
            'academic_year'  => 'required|string|max:20',
            'term'           => 'required|string|max:20',
            'remarks'        => 'nullable|string|max:255',
        ]);

        $receipt = 'RCPT-' . strtoupper(Str::random(8));

        DB::transaction(function () use ($validated, $receipt) {
            $fee = Fee::where('student_id', $validated['student_id'])
                ->where('fee_type', $validated['fee_type'])
                ->where('academic_year', $validated['academic_year'])
                ->where('term', $validated['term'])
                ->whereRaw('amount_paid < amount_due')
                ->first();

            if ($fee) {
                $fee->update([
                    'amount_paid'    => $fee->amount_paid + $validated['amount_paid'],
                    'payment_date'   => $validated['payment_date'],
                    'payment_method' => $validated['payment_method'],
                    'receipt_number' => $receipt,
                    'recorded_by'    => Auth::id(),
                ]);
            } else {
                Fee::create([
                    'student_id'     => $validated['student_id'],
                    'fee_type'       => $validated['fee_type'],
                    'amount_due'     => $validated['amount_paid'],
                    'amount_paid'    => $validated['amount_paid'],
                    'payment_date'   => $validated['payment_date'],
                    'payment_method' => $validated['payment_method'],
                    'receipt_number' => $receipt,
                    'recorded_by'    => Auth::id(),
                    'academic_year'  => $validated['academic_year'],
                    'term'           => $validated['term'],
                ]);
            }
        });

        $fee = Fee::where('receipt_number', $receipt)->first();

        return redirect()->route('bursar.payments.receipt', $fee)
            ->with('success', "Payment recorded. Receipt: {$receipt}");
    }

    public function receipt(Fee $fee)
    {
        $fee->load('student.classRoom', 'recordedBy');
        return view('bursar.payments.receipt', compact('fee'));
    }
}
