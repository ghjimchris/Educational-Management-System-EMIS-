<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendance';
    protected $primaryKey = 'attendance_id';
    protected $fillable = ['student_id', 'class_id', 'date', 'status', 'remarks', 'marked_by'];
    protected $casts = ['date' => 'date'];

    public function student()   { return $this->belongsTo(Student::class, 'student_id', 'student_id'); }
    public function classRoom() { return $this->belongsTo(ClassRoom::class, 'class_id', 'class_id'); }
    public function markedBy()  { return $this->belongsTo(Staff::class, 'marked_by', 'staff_id'); }
}
