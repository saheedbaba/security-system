<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuardBackground extends Model
{
    protected $fillable = [
        'guard_id',
        'has_conviction',
        'offence_details',
        'sentence'
    ];

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class, 'guard_id');
    }
}