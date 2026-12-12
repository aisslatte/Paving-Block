<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    const ROLES = ['owner' => 'Owner', 'kantor' => 'Karyawan Kantor', 'lapangan' => 'Karyawan Lapangan', 'pelanggan' => 'Pelanggan'];

    protected $fillable = ['name', 'email', 'phone', 'role', 'password'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed'];

    public function orders() { return $this->hasMany(Order::class); }
    public function unreadCount(): int { return Notice::where('user_id', $this->id)->whereNull('read_at')->count(); }
    public function roleLabel(): string { return self::ROLES[$this->role] ?? $this->role; }
}
