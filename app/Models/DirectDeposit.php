<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DirectDeposit extends Model
{
    use HasFactory;
    protected $table='directdeposits';
    protected $fillable = ["instrumentORmemo","ammount","date"];
}
