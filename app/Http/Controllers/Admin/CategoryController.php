<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubSection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller {
    public function index(Request $r)  {
        $items = Category::when($r->q, fn($q) => $q->where('name_ar', 'like', '%'.$r->q.'%')
                ->orWhere('name_en', 'like', '%'.$r->q.'%'))
            ->orderBy('sort')->paginate(30)->withQueryString();
        return view('admin.categories.index', compact('items'));
    }
    public function create() { return view('admin.categories.form', ['item' => new Category()]); }
    public function edit(Category $category) { return view('admin.categories.form', ['item' => $category]); }

    public function store(Request $r) { return $this->save($r, new Category()); }
    public function update(Request $r, Category $category) { return $this->save($r, $category); }

    private function save(Request $r, Category $item) {
        $data = $r->validate([
            'name_ar' => 'required|string|max:120',
            'name_en' => 'nullable|string|max:120',
            'slug'    => 'nullable|string|max:120',
            'icon'    => 'nullable|string|max:20',
            'sort'    => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);
        $data['slug'] = ($data['slug'] ?? null) ?: (Str::slug($data['name_en'] ?? $data['name_ar']) ?: Str::random(8));
        $dupe = Category::where('slug', $data['slug'])->when($item->exists, fn($q) => $q->where('id', '!=', $item->id))->exists();
        if ($dupe) $data['slug'] .= '-' . Str::random(4);
        $data['is_active'] = $r->boolean('is_active');
        $item->fill($data)->save();
        $this->ensureStandardSubSections($item);
        return redirect()->route('admin.categories.index')->with('success','تم الحفظ');
    }

    /** Every category must have the three standard branches: sale / display / info. */
    private function ensureStandardSubSections(Category $category): void {
        $standard = ['sale' => 'قسم البيع', 'display' => 'قسم العرض', 'info' => 'قسم المعلومات'];
        $sort = 0;
        foreach ($standard as $type => $name) {
            SubSection::firstOrCreate(
                ['category_id' => $category->id, 'slug' => $type],
                ['name_ar' => $name, 'type' => $type, 'sort' => $sort++, 'is_active' => true]
            );
        }
    }

    public function destroy(Category $category) { $category->delete(); return back()->with('success','تم الحذف'); }
}
