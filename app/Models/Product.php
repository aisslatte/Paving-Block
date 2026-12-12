<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];
    protected $casts = ['active' => 'boolean', 'base_price' => 'float', 'nego_min_price' => 'float'];

    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function scopeActive($q) { return $q->where('active', true); }
}
