<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as Authenticatable;
class Student extends Authenticatable
{
    protected $primaryKey = 'student_id';
    protected $fillable = [
        'index_number', 'first_name', 'last_name', 'other_names',
        'sex', 'date_of_birth', 'programme_id', 'class_id',
        'house', 'residential_status', 'guardian_name', 'guardian_phone',
        'guardian_relation', 'enrolment_date', 'status', 'photo',
        'email', 'password', 'admission_status', 'rejection_reason',
        'approved_at', 'approved_by'
    ];

        protected $hidden = ['password', 'remember_token'];
    protected $casts = [
        'date_of_birth'   => 'date',
        'enrolment_date' => 'date',
        'approved_at'     => 'datetime',
    ];

    public function programme()  { return $this->belongsTo(Programme::class, 'programme_id', 'programme_id'); }
    public function classRoom()  { return $this->belongsTo(ClassRoom::class, 'class_id', 'class_id'); }
    public function fees()       { return $this->hasMany(Fee::class, 'student_id', 'student_id'); }
    public function results()    { return $this->hasMany(Result::class, 'student_id', 'student_id'); }
    public function attendance() { return $this->hasMany(Attendance::class, 'student_id', 'student_id'); }
    public function guardians() {
        return $this->belongsToMany(Guardian::class, 'guardian_student', 'student_id', 'guardian_id')
                    ->withPivot('is_primary')->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
