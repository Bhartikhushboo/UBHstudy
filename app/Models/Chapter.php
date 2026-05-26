<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    protected $guarded = [];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function syllabusClass()
    {
        return $this->belongsTo(SyllabusClass::class, 'class_id');
    }

    public function topics()
    {
        return $this->hasMany(Topic::class)->orderBy('order_index');
    }
}
