<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Updatedphoneno extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $fillable = [
        'id',
        'cnic',
        'account_number',
        'prev_phone_number',
        'updated_phoneno',
        'description',
        'refnumber',
        'branchcode',
        'datetime'
    ];   
}
