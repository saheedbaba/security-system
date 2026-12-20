<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSite extends Model
{
    protected $fillable = [
        'client_id', 
        'name',      // <--- Make sure this is here
        'state', 
        'lga', 
        'address'
    ];
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function deployments()
    {
        return $this->hasMany(GuardDeployment::class);
    }

    public function fullLocation()
    {
        return "{$this->name} - {$this->address}";
    }

    public function state_detail()
    {
        return $this->belongsTo(State::class, 'state', 'id');
    }

    public function lga_detail()
    {
        return $this->belongsTo(Lga::class, 'lga', 'id');
    }

}
