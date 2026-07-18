<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller {
    public function index(Request $r)  {
        $banners = Banner::when($r->q, fn($q) => $q->where('title', 'like', '%'.$r->q.'%'))
            ->when($r->filled('is_active'), fn($q) => $q->where('is_active', (bool) $r->is_active))
            ->when($r->media_type, fn($q) => $q->where('media_type', $r->media_type))
            ->orderBy('sort')->paginate(20)->withQueryString();
        return view('admin.banners.index', compact('banners'));
    }
    public function create() { return view('admin.banners.form',   ['banner'  => new Banner()]); }
    public function edit(Banner $banner)   { return view('admin.banners.form', compact('banner')); }

    public function store(Request $r) { return $this->save($r, new Banner()); }
    public function update(Request $r, Banner $banner) { return $this->save($r, $banner); }

    private function save(Request $r, Banner $banner) {
        $data = $r->validate([
            'title'      => 'nullable|string|max:120',
            'subtitle'   => 'nullable|string|max:200',
            'media_type' => 'required|in:image,video',
            'media_url'  => 'nullable|string',
            'media_file' => 'nullable|image|max:5120',
            'link_url'   => 'nullable|url',
            'sort'       => 'nullable|integer',
            'is_active'  => 'nullable|boolean',
            'starts_at'  => 'nullable|date',
            'ends_at'    => 'nullable|date',
        ]);
        if ($r->hasFile('media_file')) {
            $data['media_url'] = $r->file('media_file')->store('banners','public');
        }
        unset($data['media_file']);

        if (empty($data['media_url'])) {
            return back()->withInput()->withErrors(['media_url' => 'يجب رفع صورة أو إدخال رابط للميديا.']);
        }

        $data['is_active'] = $r->boolean('is_active');
        $banner->fill($data)->save();
        return redirect()->route('admin.banners.index')->with('success','تم الحفظ');
    }
    public function destroy(Banner $banner) { $banner->delete(); return back(); }
}
