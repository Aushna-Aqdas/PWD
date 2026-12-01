<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ddenable extends Model
{
    use HasFactory;
    protected $connection = 'mysql4';
    protected $table = 'pwds';
    protected $fillable = ['user_id','d_id','fullname','fname','email','product','status','comments'];
    
}
