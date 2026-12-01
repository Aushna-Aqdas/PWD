<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HcUpdate extends Model
{
    // Explicitly define the table name if it differs from Laravel's plural convention
    protected $table = 'hc_updates';

    // Define the attributes that are mass assignable
    protected $fillable = [
        'pwdpinfos_id',
        'beneficiary_status',
        'old_firstname',
        'new_firstname',
        'old_lastname',
        'new_lastname',
        'old_address',
        'new_address',
        'old_cnic',
        'new_cnic',
        'old_father_spouse_name',
        'new_father_spouse_name',
        'old_relationship',
        'new_relationship',
        'old_cnic_issuedate',
        'new_cnic_issuedate',
        'old_phone',
        'new_phone',
        'district',
        'tehsil',
        'old_dob',
        'new_dob',
        'old_gender',
        'new_gender',
        'account_no',
        'campofficer_id',
        'updated_by'
    ];

    // Optionally, if you need timestamps (created_at, updated_at)
    public $timestamps = true;

    // Define relationships, for example, with Pwdpinfo if such a relationship exists
    public function pwdpinfo()
    {
        return $this->belongsTo(Pwdpinfo::class, 'pwdpinfos_id');
    }

    // Define accessors/mutators if you need any data transformation
    // Example accessor for full name combining old and new first/last names
    public function getOldFullnameAttribute()
    {
        return "{$this->old_firstname} {$this->old_lastname}";
    }

    public function getNewFullnameAttribute()
    {
        return "{$this->new_firstname} {$this->new_lastname}";
    }

    // Other potential methods for handling updates can go here
}
