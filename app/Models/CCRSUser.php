<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class CCRSUser extends Authenticatable
{
    protected $connection = 'ccrs';
    protected $table = 'users';
    protected $guard_name = 'web';
    
    protected $morphClass = 'App\Models\User';

    use HasRoles;

    public function childLabourRecords()
    {
        return $this->hasMany(ChildLabour::class, 'ad_id');
    }
}