<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractService extends Model
{
        protected $fillable = [
            'contract_id',
            'type',
            'qty',
            'amount'
        ];

        public function contract()
        {
            return $this->belongsTo(Contract::class);
        }
}
