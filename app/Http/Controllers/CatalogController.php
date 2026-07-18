<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubSection;
use App\Models\Country;
use App\Models\Denomination;
use App\Models\Coin;
use Illuminate\Http\Request;

class CatalogController extends Controller {
    public function sections(Request $request) {
        $categories = Category::where('is_active',true)->orderBy('sort')->get();
        $sub = in_array($request->query('sub'), ['sale','display','info']) ? $request->query('sub') : null;
        return view('catalog.sections', compact('categories','sub'));
    }
    public function subsections(Category $category) {
        $subs = $category->subSections()->where('is_active',true)->orderBy('sort')->get();
        return view('catalog.subsections', compact('category','subs'));
    }
    public function countries(Category $category, SubSection $sub) {
        $sub = $this->scopedSub($category, $sub);
        $countries = Country::whereHas('coins', fn($q)=>$q->where('category_id',$category->id)
                                                          ->where('sub_section_id',$sub->id)
                                                          ->where('status','published'))
                            ->orderBy('name_ar')->get();
        return view('catalog.countries', compact('category','sub','countries'));
    }
    public function denominations(Category $category, SubSection $sub, Country $country) {
        $sub = $this->scopedSub($category, $sub);
        $denominations = Denomination::where('country_id',$country->id)
            ->where('category_id',$category->id)->orderBy('id')->get();
        return view('catalog.denominations', compact('category','sub','country','denominations'));
    }
    public function coins(Request $request, Category $category, SubSection $sub, Country $country, Denomination $denomination) {
        $sub = $this->scopedSub($category, $sub);
        $base = Coin::published()
            ->where('category_id',$category->id)
            ->where('sub_section_id',$sub->id)
            ->where('country_id',$country->id)
            ->where('denomination_id',$denomination->id);

        $grades = (clone $base)->whereNotNull('grade')->distinct()->pluck('grade')->filter()->values();

        $coins = $base
            ->when($request->q, fn($q) => $q->where('title_ar','like','%'.$request->q.'%'))
            ->when($request->grade, fn($q) => $q->where('grade', $request->grade))
            ->when($request->filled('for_sale'), fn($q) => $q->where('for_sale', (bool) $request->for_sale))
            ->when($request->year, fn($q) => $q->where('year_issued', $request->year))
            ->when($request->min_price, fn($q) => $q->where('price', '>=', $request->min_price))
            ->when($request->max_price, fn($q) => $q->where('price', '<=', $request->max_price))
            ->when($request->sort === 'price_asc', fn($q) => $q->orderBy('price'))
            ->when($request->sort === 'price_desc', fn($q) => $q->orderByDesc('price'))
            ->when($request->sort === 'oldest', fn($q) => $q->orderBy('year_issued'))
            ->when(!in_array($request->sort, ['price_asc','price_desc','oldest']), fn($q) => $q->latest())
            ->with('images','country','denomination','category')->paginate(24)->withQueryString();

        return view('catalog.coins', compact('category','sub','country','denomination','coins','grades'));
    }

    /** Ensure the sub-section belongs to the given category (slugs are shared across categories). */
    private function scopedSub(Category $category, SubSection $sub): SubSection {
        return $category->subSections()->where('slug', $sub->slug)->firstOrFail();
    }
}
