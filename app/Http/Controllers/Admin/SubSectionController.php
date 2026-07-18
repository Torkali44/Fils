<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubSection;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubSectionController extends Controller {
    public function index(Request $r)  {
        $items = SubSection::with('category')
            ->when($r->q, fn($q) => $q->where('name_ar', 'like', '%'.$r->q.'%'))
            ->when($r->category_id, fn($q) => $q->where('category_id', $r->category_id))
            ->when($r->type, fn($q) => $q->where('type', $r->type))
            ->latest()->paginate(30)->withQueryString();
        return view('admin.subsections.index', ['items' => $items, 'categories' => Category::orderBy('sort')->get()]);
    }
    public function create() { return view('admin.subsections.form', ['item' => new SubSection(), 'categories' => Category::orderBy('sort')->get()]); }
    public function edit(SubSection $subsection) { return view('admin.subsections.form', ['item' => $subsection, 'categories' => Category::orderBy('sort')->get()]); }

    public function store(Request $r) { return $this->save($r, new SubSection()); }
    public function update(Request $r, SubSection $subsection) { return $this->save($r, $subsection); }

    private function save(Request $r, SubSection $item) {
        $data = $r->validate([
            'name_ar'     => 'required|string|max:120',
            'slug'        => 'nullable|string|max:120',
            'type'        => 'required|in:sale,display,info',
            'category_id' => 'required|exists:categories,id',
            'sort'        => 'nullable|integer',
            'is_active'   => 'nullable|boolean',
        ]);
        $data['slug'] = ($data['slug'] ?? null) ?: $data['type'];
        $data['is_active'] = $r->boolean('is_active');

        $exists = SubSection::where('category_id', $data['category_id'])
            ->where('slug', $data['slug'])
            ->when($item->exists, fn($q) => $q->where('id', '!=', $item->id))
            ->exists();
        if ($exists) {
            return back()->withInput()->withErrors(['slug' => 'يوجد فرع بنفس المعرّف داخل هذا القسم بالفعل.']);
        }

        $item->fill($data)->save();
        return redirect()->route('admin.subsections.index')->with('success','تم الحفظ');
    }
    public function destroy(SubSection $subsection) { $subsection->delete(); return back(); }
}
