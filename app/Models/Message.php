<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $guarded = [];
    protected $casts = ['needs_owner' => 'boolean', 'amount' => 'float'];

    public function user() { return $this->belongsTo(User::class); }
    public function order() { return $this->belongsTo(Order::class); }

    public static function system(Order $order, string $body): self
    {
        return self::create(['order_id' => $order->id, 'kind' => 'system', 'body' => $body]);
    }
}
