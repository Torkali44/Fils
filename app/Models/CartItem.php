<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CartItem extends Model {
    protected $fillable = ['user_id','coin_id','qty'];
    public function coin() { return $this->belongsTo(Coin::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function lineTotal(): float { return (float)($this->coin->price ?? 0) * $this->qty; }
}
