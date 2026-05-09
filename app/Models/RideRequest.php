<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RideRequest extends Model
{
    protected $fillable = ['ride_id', 'driver_id', 'status'];
public function ride() { return $this->belongsTo(Ride::class); }
public function driver() { return $this->belongsTo(Driver::class); }
}
