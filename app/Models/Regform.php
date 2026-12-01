<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Regform extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'regforms';

    public function relatives() {
        return $this->hasMany(Relative::class,'regform_id');



    }
}
