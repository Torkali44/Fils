<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Denomination;
use App\Models\Country;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DenominationController extends Controller {
    public function index(Request $r)  {
        $items = Denomination::with('country','category')
            ->when($r->q, fn($q) => $q->where('name_ar', 'like', '%'.$r->q.'%'))
            ->when($r->country_id, fn($q) => $q->where('country_id', $r->country_id))
            ->when($r->category_id, fn($q) => $q->where('category_id', $r->category_id))
            ->latest()->paginate(30)->withQueryString();
        return view('admin.denominations.index', [
            'items' => $items,
            'countries' => Country::orderBy('name_ar')->get(),
            'categories' => Category::orderBy('sort')->get(),
        ]);
    }
    public function create() { return view('admin.denominations.form', $this->refs(new Denomination())); }
    public function edit(Denomination $denomination) { return view('admin.denominations.form', $this->refs($denomination)); }

    public function store(Request $r) { return $this->save($r, new Denomination()); }
    public function update(Request $r, Denomination $denomination) { return $this->save($r, $denomination); }

    private function refs(Denomination $item): array {
        return [
            'item'       => $item,
            'countries'  => Country::orderBy('name_ar')->get(),
            'categories' => Category::orderBy('sort')->get(),
        ];
    }

    private function save(Request $r, Denomination $item) {
        $data = $r->validate([
            'country_id'    => 'required|exists:countries,id',
            'category_id'   => 'required|exists:categories,id',
            'name_ar'       => 'required|string|max:120',
            'slug'          => 'nullable|string|max:120',
            'face_value'    => 'nullable|numeric',
            'currency_code' => 'nullable|string|max:8',
        ]);
        $data['slug'] = ($data['slug'] ?? null) ?: (Str::slug($data['name_ar']) ?: Str::random(8));
        $exists = Denomination::where('country_id', $data['country_id'])
            ->where('category_id', $data['category_id'])
            ->where('slug', $data['slug'])
            ->when($item->exists, fn($q) => $q->where('id', '!=', $item->id))
            ->exists();
        if ($exists) $data['slug'] .= '-' . Str::random(4);
        $item->fill($data)->save();
        return redirect()->route('admin.denominations.index')->with('success','تم الحفظ');
    }
    public function destroy(Denomination $denomination) { $denomination->delete(); return back(); }
}
