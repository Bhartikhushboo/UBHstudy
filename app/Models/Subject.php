<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $guarded = [];

    public function classes()
    {
        return $this->belongsToMany(SyllabusClass::class, 'class_subjects', 'subject_id', 'class_id')
                    ->withPivot('is_active');
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }
}

