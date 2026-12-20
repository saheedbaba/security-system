<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Contract extends Model
{
        protected $fillable = [
            'client_id',
            'contract_number',
            'mou_date',
            'deployment_date',
            'start_date',
            'end_date',
            'total_contract_amount',
            'day_shift',
            'night_shift',
            'total_personnel',
            'status',
            'state_id'
        ];

        protected $casts = [
            'mou_date' => 'date',
            'deployment_date' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
        ];

        public function client()
        {
            return $this->belongsTo(Client::class);
        }

        public function services()
        {
            return $this->hasMany(ContractService::class);
        }

        public function state()
        {
            return $this->belongsTo(State::class);
        }

        /**
         * Scope to filter contracts by user's state
         * Super admin can see all; other roles only see their state
         */
        public function scopeByUserState($query, $user)
        {
            if (!$user->hasRole('super_admin') && $user->state_id) {
                return $query->where('state_id', $user->state_id);
            }
            return $query;
        }

        public function getDurationMonthsAttribute()
        {
            // Use start_date and end_date if available
            if ($this->start_date && $this->end_date) {
                return $this->start_date->diffInMonths($this->end_date);
            }

            // Fallback to deployment_date and mou_date
            if (! $this->mou_date || ! $this->deployment_date) {
                return null;
            }

            return $this->mou_date->diffInMonths($this->deployment_date);
        }
}
