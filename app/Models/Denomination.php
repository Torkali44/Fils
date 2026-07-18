<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Denomination extends Model {
    protected $fillable = ['country_id','category_id','name_ar','slug','face_value','currency_code'];
    public function country()  { return $this->belongsTo(Country::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function coins()    { return $this->hasMany(Coin::class); }
    public function getRouteKeyName(){ return 'slug'; }
}
