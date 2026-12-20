<?php

namespace App\Models;

use App\Models\Guard;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class FingerprintIdentificationRecord extends Model
{
    protected $fillable = [
        'guard_id',
        'identified_guard_id',
        'scope_site_id',
        'created_by',
        'method',
        'success',
        'score',
        'threshold',
        'note',
    ];

    protected $casts = [
        'success' => 'boolean',
        'score' => 'double',
        'threshold' => 'double',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scannedGuard()
    {
        return $this->belongsTo(Guard::class, 'guard_id');
    }

    public function identifiedGuard()
    {
        return $this->belongsTo(Guard::class, 'identified_guard_id');
    }

    public function activeDeployment()
    {
        return $this->hasOne(GuardDeployment::class, 'guard_id', 'identified_guard_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeSuccessful($query)
    {
        return $query->where('success', true);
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
