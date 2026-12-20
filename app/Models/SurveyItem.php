<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyItem extends Model
{
    protected $fillable = [
        'survey_id',
        'description',
        'is_available',
        'remarks'
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }
}
