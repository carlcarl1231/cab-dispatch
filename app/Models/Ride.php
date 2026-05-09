<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $customer_id
 * @property int|null $driver_id
 * @property string $pickup_address
 * @property string $dropoff_address
 * @property float|null $pickup_lat
 * @property float|null $pickup_lng
 * @property float|null $dropoff_lat
 * @property float|null $dropoff_lng
 * @property float|null $distance_km
 * @property float|null $fare
 * @property string $status
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Ride extends Model
{
    use HasFactory;

    protected $fillable = [
    'customer_id', 'driver_id', 'pickup_address', 'dropoff_address',
    'pickup_lat', 'pickup_lng', 'dropoff_lat', 'dropoff_lng',
    'distance_km', 'fare', 'status', 'accepted_at', 'completed_at',
    'notes', 'promo_code_id', 'discount_amount',
];
   protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
    'accepted_at' => 'datetime',
    'completed_at' => 'datetime',
];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
