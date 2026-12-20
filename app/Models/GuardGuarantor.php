<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;


class GuardGuarantor extends Model
{
    protected $fillable = [
        'guard_id',
        'name',
        'date_of_birth',
        'sex',
        'marital_status',
        'phone',
        'email',
        'state',
        'lga',
        'residential_address',
        'permanent_address',
        'occupation',
        'relationship',
        'years_known',
        'employer_name',
        'employer_phone',
        'id_type',
        'id_file'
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

    public function getFullNameAttribute()
    {
        return $this->name; // or combine fields if needed
    }
}