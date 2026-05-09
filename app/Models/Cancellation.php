<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancellation extends Model
{
    protected $fillable = ['ride_id', 'cancelled_by', 'reason'];
    
    public function ride()
    {
        return $this->belongsTo(Ride::class);
    }
    
    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }
}