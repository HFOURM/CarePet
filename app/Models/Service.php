<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'type',
        'description',
        'max_capacity',
    ];

    public function slots() {
        return $this->hasMany(Slot::class);
    }

    public function bookings() {
        return $this->hasMany(Booking::class);
    }
}
