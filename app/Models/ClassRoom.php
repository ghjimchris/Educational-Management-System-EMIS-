<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    protected $table = 'classes';
    protected $primaryKey = 'class_id';
    protected $fillable = ['name', 'form', 'stream'];

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id', 'class_id');
    }
}
