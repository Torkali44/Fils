<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Banner extends Model {
    protected $fillable = ['title','subtitle','media_type','media_url','link_url','sort','is_active','starts_at','ends_at'];
    protected $casts = ['is_active'=>'bool','starts_at'=>'datetime','ends_at'=>'datetime'];
    public function scopeActive($q) {
        $now = now();
        return $q->where('is_active', true)
                 ->where(fn($x)=>$x->whereNull('starts_at')->orWhere('starts_at','<=',$now))
                 ->where(fn($x)=>$x->whereNull('ends_at')->orWhere('ends_at','>=',$now))
                 ->orderBy('sort');
    }
}
