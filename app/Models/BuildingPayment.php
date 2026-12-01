<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildingPayment extends Model
{
    use HasFactory;

    protected $table = 'building_payments';

    protected $fillable = [
        'building_id',
        'referencenumber',
        'vouchernumber',
        'status',
        'bankCode',
        'amountPaid',
        'paidDate',
        'paidTime',
        'payment_method',
        'payment_details'
    ];

    protected $casts = [
        'payment_details' => 'array',
        'amountPaid' => 'decimal:2',
        'paidDate' => 'date',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }
}
