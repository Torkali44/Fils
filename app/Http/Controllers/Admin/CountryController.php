<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CountryController extends Controller {
    public function index(Request $r)  {
        $items = Country::when($r->q, fn($q) => $q->where('name_ar', 'like', '%'.$r->q.'%')
                ->orWhere('name_en', 'like', '%'.$r->q.'%'))
            ->orderBy('name_ar')->paginate(30)->withQueryString();
        return view('admin.countries.index', compact('items'));
    }
    public function create() { return view('admin.countries.form', ['item' => new Country()]); }
    public function edit(Country $country) { return view('admin.countries.form', ['item' => $country]); }

    public function store(Request $r) { return $this->save($r, new Country()); }
    public function update(Request $r, Country $country) { return $this->save($r, $country); }

    private function save(Request $r, Country $item) {
        $data = $r->validate([
            'name_ar' => 'required|string|max:120',
            'name_en' => 'nullable|string|max:120',
            'slug'    => 'nullable|string|max:120',
            'iso2'    => 'nullable|string|max:2',
            'flag'    => 'nullable|string|max:16',
        ]);
        $data['slug'] = ($data['slug'] ?? null) ?: (Str::slug($data['name_en'] ?? $data['name_ar']) ?: Str::random(8));
        $dupe = Country::where('slug', $data['slug'])->when($item->exists, fn($q) => $q->where('id', '!=', $item->id))->exists();
        if ($dupe) $data['slug'] .= '-' . Str::random(4);
        $item->fill($data)->save();
        return redirect()->route('admin.countries.index')->with('success','تم الحفظ');
    }
    public function destroy(Country $country) { $country->delete(); return back(); }
}
