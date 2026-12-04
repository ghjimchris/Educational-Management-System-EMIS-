<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $primaryKey = 'fee_id';
    protected $fillable = [
        'student_id', 'fee_type', 'amount_due', 'amount_paid',
        'payment_date', 'payment_method', 'receipt_number',
        'recorded_by', 'academic_year', 'term',
    ];
    protected $casts = ['payment_date' => 'date'];

    public function student()    { return $this->belongsTo(Student::class, 'student_id', 'student_id'); }
    public function recordedBy() { return $this->belongsTo(Staff::class, 'recorded_by', 'staff_id'); }
}
