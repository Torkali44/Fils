<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable {
    use Notifiable;

    protected $fillable = ['name','country_code','phone','email','password','avatar','shop_name','bio','is_active'];
    protected $hidden   = ['password','remember_token'];
    protected $casts    = ['phone_verified_at' => 'datetime', 'is_active' => 'bool'];

    public function roles(): BelongsToMany { return $this->belongsToMany(Role::class); }
    public function coins(): HasMany       { return $this->hasMany(Coin::class, 'seller_id'); }
    public function orders(): HasMany      { return $this->hasMany(Order::class); }
    public function cartItems(): HasMany   { return $this->hasMany(CartItem::class); }

    public function hasRole(string $name): bool {
        return $this->roles()->where('name', $name)->exists();
    }
    public function isAdmin(): bool  { return $this->hasRole('admin');  }
    public function isSeller(): bool { return $this->hasRole('seller'); }

    public function fullPhone(): string { return $this->country_code . $this->phone; }
}
