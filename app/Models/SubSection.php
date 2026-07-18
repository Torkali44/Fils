<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SubSection extends Model {
    protected $fillable = ['name_ar','slug','type','category_id','sort','is_active'];
    public function category() { return $this->belongsTo(Category::class); }
    public function coins()    { return $this->hasMany(Coin::class); }
    public function getRouteKeyName(){ return 'slug'; }
}
