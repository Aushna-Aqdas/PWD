<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormBRecord extends Model
{
    protected $connection = 'ccrs';

    protected $guarded = [];
    protected $appends = ['father_cnic_front_url'];

    public function child()
    {
        return $this->belongsTo(ChildLabour::class, 'child_labour_id');
    }

    public function adUser()
    {
        return $this->belongsTo(User::class, 'ad_id');
    }

    public function getFatherCnicFrontUrlAttribute(): ?string
    {
        if (!$this->father_cnic_front) {
            return null;
        }

        return route('attachments.form-b.father-cnic-front', ['record' => $this->id]);
    }
}