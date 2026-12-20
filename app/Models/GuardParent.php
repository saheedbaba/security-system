<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuardParent extends Model
{
    protected $fillable = [
        'guard_id',
        'father_name',
        'father_nationality',
        'father_state',
        'father_lga',
        'father_occupation',
        'father_phone',
        'father_address',
        'mother_name'
    ];

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class, 'guard_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state');
    }

    public function lga()
    {
        return $this->belongsTo(Lga::class, 'lga');
    }

}