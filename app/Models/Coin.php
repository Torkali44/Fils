<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Coin extends Model {
    protected $guarded = ['id'];
    protected $casts = ['for_sale' => 'bool'];

    public function seller():  BelongsTo { return $this->belongsTo(User::class, 'seller_id'); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function subSection(): BelongsTo { return $this->belongsTo(SubSection::class); }
    public function country(): BelongsTo { return $this->belongsTo(Country::class); }
    public function denomination(): BelongsTo { return $this->belongsTo(Denomination::class); }
    public function images():  HasMany  { return $this->hasMany(CoinImage::class)->orderBy('sort'); }

    public function scopePublished($q) { return $q->where('status','published'); }
    public function scopeForSale($q)   { return $q->where('for_sale', true)->where('stock','>',0); }

    public function getRouteKeyName(){ return 'slug'; }
    public function cover(): ?string  { return optional($this->images->first())->path; }
}
