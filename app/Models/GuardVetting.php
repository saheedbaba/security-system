<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuardVetting extends Model
{
    protected $fillable = [
        'guard_id',
        'application_complete',
        'guarantor_complete',
        'applicant_verified',
        'guarantor_verified',
        'vetting_comment',
        'verification_date',
        'verification_time',
        'vetting_officer_id',
        'recommendation',
        'deployment_date',
        'deployment_location',
        'manager_comment',
        'manager_id',
        'approved_at',
        'state_id'
    ];

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class, 'guard_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Scope to filter vettings by user's state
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