<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
        protected $primaryKey = 'result_id';
    protected $fillable = [
        'student_id', 'subject_id', 'term', 'academic_year',
        'class_score', 'exam_score', 'total_score', 'grade',
        'position_in_class', 'remarks', 'recorded_by', 'date_recorded',
    ];

    public function student()    { return $this->belongsTo(Student::class, 'student_id', 'student_id'); }
    public function subject()    { return $this->belongsTo(Subject::class, 'subject_id', 'subject_id'); }
    public function recordedBy() { return $this->belongsTo(Staff::class, 'recorded_by', 'staff_id'); }
}
