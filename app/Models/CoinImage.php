<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CoinImage extends Model {
    protected $fillable = ['coin_id','path','caption','sort'];
    public function coin(){ return $this->belongsTo(Coin::class); }
}
