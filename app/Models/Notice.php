<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $guarded = [];
    protected $casts = ['read_at' => 'datetime'];

    public function order() { return $this->belongsTo(Order::class); }

    public static function send(?int $userId, string $title, ?string $body = null, ?int $orderId = null): void
    {
        if ($userId) self::create(['user_id' => $userId, 'title' => $title, 'body' => $body, 'order_id' => $orderId]);
    }

    public static function toRole(string $role, string $title, ?string $body = null, ?int $orderId = null): void
    {
        User::where('role', $role)->pluck('id')->each(fn ($id) => self::send($id, $title, $body, $orderId));
    }
}
