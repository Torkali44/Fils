<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model {
    protected $fillable = ['name_ar','name_en','slug','icon','cover','sort','is_active'];
    public function subSections() { return $this->hasMany(SubSection::class); }
    public function denominations(){ return $this->hasMany(Denomination::class); }
    public function coins()        { return $this->hasMany(Coin::class); }
    public function getRouteKeyName(){ return 'slug'; }
}
