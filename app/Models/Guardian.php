<?php

namespace App\Models;

use App\Models\Student;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Guardian extends Authenticatable
{
    protected $primaryKey = 'guardian_id';
    protected $fillable = [
        'first_name', 'last_name','other_names', 'relation', 'phone_number', 'email',
        'occupation', 'address', 'password',
    ];
    protected $hidden = ['password', 'remember_token'];

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'guardian_student', 'guardian_id', 'student_id')
                    ->withPivot('is_primary')->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}

