<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guard extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::addGlobalScope('state_access', function (Builder $builder) {
            $user = auth()->user();

            if ($user && ! $user->hasRole('super_admin') && $user->state_id) {
                $builder->where('state_id', $user->state_id);
            }
        });
    }

    protected $fillable = [
        'title',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'place_of_birth',
        'nationality',
        'sex',
        'height',
        'complexion',
        'marital_status',
        'phone',
        'residential_address',
        'permanent_address',
        'state_of_origin',
        'lga',
        'state_id',
        'religion',
        'photo',
        'fingerprint_image',
        'fingerprint_hash',
        'fingerprint_template',
        'status',
        'guard_code',
        'submitted_at',
        'approved_at',
        'rejected_at',
        'rejection_reason',
        'approved_by',
        'fingerprint_device',
        'fingerprint_captured_at',
        'availability_status',
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'fingerprint_captured_at' => 'datetime',
    ];

    // Parent Information
    public function parent()
    {
        return $this->hasOne(GuardParent::class);
    }

    // Next of Kin
    public function nextOfKin()
    {
        return $this->hasOne(GuardNextOfKin::class);
    }

    // Dependants
    public function dependants()
    {
        return $this->hasMany(GuardDependant::class);
    }

    // Employment History
    public function employments()
    {
        return $this->hasMany(GuardEmployment::class);
    }

    // Other Experience
    public function experiences()
    {
        return $this->hasMany(GuardExperience::class);
    }

    // Education
    public function educations()
    {
        return $this->hasMany(GuardEducation::class);
    }

    // Guarantors
    public function guarantors()
    {
        return $this->hasMany(GuardGuarantor::class);
    }

    // References
    public function references()
    {
        return $this->hasMany(GuardReference::class);
    }

    // Background Check
    public function background()
    {
        return $this->hasOne(GuardBackground::class);
    }

    // Vetting
    public function vetting()
    {
        return $this->hasOne(GuardVetting::class);
    }

    //Documents
    public function documents()
    {
        return $this->hasOne(GuardDocument::class);    
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_of_origin');
    }

    public function assignedState()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function local()
    {
        return $this->belongsTo(Lga::class, 'lga');
    }

    /**
     * Scope to filter guards by user's state
     * Super admin can see all; other roles only see their state
     */
    public function scopeByUserState($query, $user)
    {
        if (!$user->hasRole('super_admin') && $user->state_id) {
            return $query->where('state_id', $user->state_id);
        }
        return $query;
    }

    public function deployments()
    {
        return $this->hasMany(GuardDeployment::class);
    }

    public function activeDeployment()
    {
        return $this->hasOne(GuardDeployment::class)
            ->whereNull('end_date')
            ->whereIn('status', ['pending_resume', 'resumed'])
            ->where('is_cover', false);
    }

    public function coverDuties()
    {
        return $this->hasMany(GuardDeployment::class)
            ->where('is_cover', true);
    }

    public function activeCoverDuty()
    {
        return $this->hasOne(GuardDeployment::class)
            ->whereNull('end_date')
            ->where('is_cover', true);
    }

    public function pendingDeployment()
    {
        return $this->hasOne(GuardDeployment::class)
            ->whereNull('end_date')
            ->where('status','pending_resume');
    }

    public function resumedDeployment()
    {
        return $this->hasOne(GuardDeployment::class)
            ->whereNull('end_date')
            ->where('status','resumed');
    }

    public function abandonedDeployment()
    {
        return $this->hasOne(GuardDeployment::class)
            ->whereNull('end_date')
            ->where('status','abandoned');
    }
    
    //Attribute
    public function getFullNameAttribute(){
        return $this->first_name . ' '. $this->last_name.' '.$this->middle_name;
    }

        /**
 * Current deployment status for reporting / attendance.
 */
    public function getDeploymentStatusAttribute(): string
    {
        // Active resumed deployment
        if ($this->resumedDeployment()->exists()) {
            return 'active';
        }

        // Pending resume
        if ($this->pendingDeployment()->exists()) {
            return 'pending_resume';
        }

        // Abandoned
        if ($this->abandonedDeployment()->exists()) {
            return 'abandoned';
        }

        // Active cover duty
        if ($this->activeCoverDuty()->exists()) {
            return 'cover_duty';
        }

        return 'not_deployed';
    }

}