<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    //
    protected $fillable = ['user_id', 'phone', 'vehicle_model', 'license_plate', 'color', 'current_lat', 'current_lng', 'status', 'rating'];
public function user() { return $this->belongsTo(User::class); }
public function rides() { return $this->hasMany(Ride::class); }
}
