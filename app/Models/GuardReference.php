<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuardReference extends Model
{
    protected $fillable = [
        'guard_id',
        'name',
        'phone',
        'email',
        'occupation',
        'address'
    ];

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class, 'guard_id');
    }
}