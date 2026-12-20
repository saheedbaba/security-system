<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'business_type',
        'contact_person',
        'address',
        'phone',
        'contact_phone',
        'email',
        'state_id',
    ];

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function deployments()
    {
        return $this->hasMany(GuardDeployment::class);
    }

    public function sites()
    {
        return $this->hasMany(ClientSite::class);
    }

    public function surveys()
    {
        return $this->hasMany(Survey::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Scope to filter clients by user's state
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
