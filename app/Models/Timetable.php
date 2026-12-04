<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    protected $primaryKey = 'timetable_id';
    protected $fillable = [
        'class_id', 'subject_id', 'staff_id', 'day_of_week',
        'start_time', 'end_time', 'room', 'academic_year', 'term',
    ];

    public function classRoom() { return $this->belongsTo(ClassRoom::class, 'class_id', 'class_id'); }
    public function subject()   { return $this->belongsTo(Subject::class, 'subject_id', 'subject_id'); }
    public function staff()     { return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');}
}
