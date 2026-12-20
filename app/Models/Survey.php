<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'client_id',
        'client_site_id',
        'client_name',
        'location_address',
        'facility_type',
        'conducted_by',
        'survey_datetime',
        'other_notes',
        'approved_by',
        'state_id'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function items()
    {
        return $this->hasMany(SurveyItem::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Scope to filter surveys by user's state
     * Super admin can see all; other roles only see their state
     */
    public function scopeByUserState($query, $user)
    {
        if (!$user->hasRole('super_admin') && $user->state_id) {
            return $query->where('state_id', $user->state_id);
        }
        return $query;
    }
}