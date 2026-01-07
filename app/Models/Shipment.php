<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = [
        'order_id',
        'tracking_number',
        'service_type',
        'origin',
        'destination',
        'status',
        'eta',
    ];

    protected $casts = [
        'eta' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function etaProgress(): int
    {
        if (!$this->created_at || !$this->eta) {
            return 0;
        }

        $start = $this->created_at->timestamp;
        $end   = $this->eta->timestamp;
        $now   = now()->timestamp;

        if ($now >= $end) {
            return 100;
        }

        $total   = max(1, $end - $start);
        $passed  = max(0, $now - $start);
        $percent = ($passed / $total) * 100;

        return (int) round(min(100, max(0, $percent)));
    }
}
