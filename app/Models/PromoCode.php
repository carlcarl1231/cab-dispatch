<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
  protected $fillable = ['code', 'type', 'value', 'min_spend', 'usage_limit', 'used_count', 'expires_at'];

public function isValid()
{
    return (!$this->expires_at || $this->expires_at->isFuture()) &&
           (!$this->usage_limit || $this->used_count < $this->usage_limit);
}

public function applyDiscount($subtotal)
{
    if ($this->min_spend && $subtotal < $this->min_spend) return $subtotal;
    if ($this->type == 'fixed') return max(0, $subtotal - $this->value);
    return max(0, $subtotal - ($subtotal * $this->value / 100));
}
protected $casts = [
    'expires_at' => 'datetime',
];
}