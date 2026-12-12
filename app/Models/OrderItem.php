<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $guarded = [];

    public function product() { return $this->belongsTo(Product::class); }
    public function order() { return $this->belongsTo(Order::class); }
    /** luas yang dipakai: hasil ukur (jika ada), kalau belum pakai perkiraan pelanggan */
    public function getQtyAttribute(): float { return (float) ($this->final_area ?? $this->est_area); }
}
