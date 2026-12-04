<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    //
    protected $primaryKey = 'programme_id';
    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'programme_id', 'programme_id');
    }
}
