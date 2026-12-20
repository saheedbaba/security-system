<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuardDependant extends Model
{
    protected $fillable = [
        'guard_id',
        'name',
        'date_of_birth',
        'relationship'
    ];

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class, 'guard_id');
    }
}