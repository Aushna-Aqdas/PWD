<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HimmatCard extends Model
{
    protected $table = 'himmatcards';
    use HasFactory;
    protected $fillable = ['pwdpinfos_id','district','tehsil','board','fittowork','pmt_score','batch_no','assigned_to','assign_date','migfrom_district','migrated_date'];
}
