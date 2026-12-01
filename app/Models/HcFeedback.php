<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HcFeedback extends Model
{
    protected $table = 'hc_feedback';
    protected $fillable = ['pwdpinfo_id', 'A1', 'A2', 'A3', 'A4', 'A5', 'source', 'created_at', 'updated_at','dead','remarks'];
    use HasFactory;
}
