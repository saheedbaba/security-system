<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuardEducation extends Model
{
    protected $table = 'guard_educations';
    protected $fillable = [
        'guard_id',
        'qualification',
        'school_name',
        'year'
    ];

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class, 'guard_id');
    }
}