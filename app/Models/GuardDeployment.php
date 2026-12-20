<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuardDeployment extends Model
{
    protected $fillable = [
        'guard_id',
        'client_id',
        'client_site_id',
        'location',
        'deployment_date',
        'end_date',
        'assigned_by',
        'is_cover',
        'state_id',
        'status',
        'resumed_at',
        'abandoned_at',
        'abandoned_by',
        'abandonment_reason',
        'confirmed_by',
    ];

    protected $casts = [
        'is_cover' => 'boolean',
    ];

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class, 'guard_id')->withTrashed();
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function site()
    {
        return $this->belongsTo(ClientSite::class, 'client_site_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Scope to filter deployments by user's state
     * Super admin can see all; other roles only see their state
     */
    public function scopeByUserState($query, $user)
    {
        if (!$user->hasRole('super_admin') && $user->state_id) {
            return $query->where('state_id', $user->state_id);
        }
        return $query;
    }

    public function getWaitingDaysAttribute()
    {
        return Carbon\Carbon::parse($this->deployment_date)
            ->diffInDays(now());
    }

    public function getIsOverdueAttribute()
    {
        return $this->waiting_days >= 3;
    }
}
