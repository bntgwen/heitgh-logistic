<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'sender_name',
        'phone',
        'service_type',
        'item_type',
        'weight',
        'origin',
        'destination',
        'note',
    ];

    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }
}
