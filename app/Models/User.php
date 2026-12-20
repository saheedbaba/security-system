<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'position',
        'profile_photo',
        'is_active',
        'state_id',
        'created_by',
        'updated_by'
    ];


    public function creator()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class,'updated_by');
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Scope to filter by user's state (if not super_admin)
     * Super admin users (state_id = null) can see all states
     */
    public function scopeByUserState($query, User $user)
    {
        if (!$user->hasRole('super_admin') && $user->state_id) {
            return $query->where('state_id', $user->state_id);
        }
        return $query;
    }
}