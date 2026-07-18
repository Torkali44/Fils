<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Country extends Model {
    protected $fillable = ['name_ar','name_en','slug','iso2','flag'];
    public function denominations(){ return $this->hasMany(Denomination::class); }
    public function coins()        { return $this->hasMany(Coin::class); }
    public function getRouteKeyName(){ return 'slug'; }
}
