<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Staff extends Authenticatable
{
     protected $table = 'staff';
    protected $primaryKey = 'staff_id';
    protected $fillable = [
        'first_name', 'last_name', 'sex', 'qualification', 'position',
        'role', 'department', 'employment_date', 'phone', 'email',
        'password', 'status',
    ];
    protected $casts = [
    'employment_date' => 'date',
];
    protected $hidden = ['password', 'remember_token'];

    public function hasRole(string|array $roles): bool
    {
        return in_array($this->role, (array) $roles);
    }

    public function isAdmin(): bool   { return $this->role === 'admin'; }
    public function isTeacher(): bool { return $this->role === 'teacher'; }
    public function isBursar(): bool  { return $this->role === 'bursar'; }

    
}
