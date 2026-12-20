<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = ['name'];

    public function lgas()
    {
        return $this->hasMany(Lga::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function guards()
    {
        return $this->hasMany(Guard::class, 'state_id');
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function clientSites()
    {
        return $this->hasMany(ClientSite::class, 'state');
    }

    public function deployments()
    {
        return $this->hasMany(GuardDeployment::class);
    }

    public function vettings()
    {
        return $this->hasMany(GuardVetting::class);
    }

    public function surveys()
    {
        return $this->hasMany(Survey::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }
}

