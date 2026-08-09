<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'party_size',
        'reservation_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'reservation_date' => 'datetime',
        'party_size' => 'integer',
    ];
}