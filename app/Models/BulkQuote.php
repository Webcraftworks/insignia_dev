<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkQuote extends Model
{
    protected $fillable = [
        'company_name',
        'contact_person',
        'email',
        'phone',
        'requirements',
        'quantity_estimate',
        'status',
        'quoted_price',
    ];

    protected $casts = [
        'quantity_estimate' => 'integer',
        'quoted_price' => 'decimal:2',
    ];
}
