<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
        protected $primaryKey = 'subject_id';
    protected $fillable = ['subject_name', 'subject_code', 'subject_credit_load'];

    public function results()
    {
        return $this->hasMany(Result::class, 'subject_id', 'subject_id');
    }
}
