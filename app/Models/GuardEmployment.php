<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuardEmployment extends Model
{
    protected $fillable = [
        'guard_id',
        'job_title',
        'employer_name',
        'employer_address',
        'date_from',
        'date_to',
        'reason_for_leaving'
    ];

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class, 'guard_id');
    }
}