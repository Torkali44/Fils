<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrderItem extends Model {
    protected $guarded = ['id'];
    public function order()  { return $this->belongsTo(Order::class); }
    public function coin()   { return $this->belongsTo(Coin::class); }
    public function seller() { return $this->belongsTo(User::class,'seller_id'); }
}
