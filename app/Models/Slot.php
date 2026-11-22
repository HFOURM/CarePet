<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
    protected $fillable = [
        'service_id',
        'date',
        'time_slot',
        'remaining_quota',
    ];

    public function service() {
        return $this->belongsTo(Service::class);
    }
}
