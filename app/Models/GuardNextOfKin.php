<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuardNextOfKin extends Model
{
    protected $table = 'guard_next_of_kins';
    protected $fillable = [
        'guard_id',
        'name',
        'relationship',
        'phone',
        'address'
    ];

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class, 'guard_id');
    }
}