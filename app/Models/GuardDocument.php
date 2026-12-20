<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuardDocument extends Model
{
    protected $fillable = [
        'guard_id',
        'photo',
        'id_card',
        'certificate'
    ];

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class, 'guard_id');
    }

}
