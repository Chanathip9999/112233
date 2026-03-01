<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    protected $fillable = [
        'room_id',
        'tenant_id',
        'tenant_name',
        'type',        // rent | water | electricity | other
        'description',
        'amount',
        'date',
        'status',
        'updated_at',
        'created_at',
        'remark',
        'booking_id'    // paid | unpaid
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'float',
    ];

    public function room()
    {
        return $this->belongsTo(Rooms::class);
    }
}