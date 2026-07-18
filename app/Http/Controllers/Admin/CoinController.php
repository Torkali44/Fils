<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Denomination;
use Illuminate\Http\Request;

class CoinController extends Controller {
    public function index(Request $r) {
        $items = Coin::with('seller','category','country','denomination')
            ->when($r->q, fn($q) => $q->where('title_ar', 'like', '%'.$r->q.'%')
                ->orWhere('serial_number', 'like', '%'.$r->q.'%'))
            ->when($r->status, fn($q) => $q->where('status', $r->status))
            ->when($r->category_id, fn($q) => $q->where('category_id', $r->category_id))
            ->when($r->country_id, fn($q) => $q->where('country_id', $r->country_id))
            ->when($r->denomination_id, fn($q) => $q->where('denomination_id', $r->denomination_id))
            ->when($r->grade, fn($q) => $q->where('grade', $r->grade))
            ->when($r->filled('for_sale'), fn($q) => $q->where('for_sale', (bool) $r->for_sale))
            ->latest()->paginate(30)->withQueryString();
        return view('admin.coins.index', [
            'items' => $items,
            'categories' => Category::orderBy('sort')->get(),
            'countries' => Country::orderBy('name_ar')->get(),
            'denominations' => Denomination::with('country')->orderBy('name_ar')->get(),
            'grades' => Coin::query()->whereNotNull('grade')->distinct()->pluck('grade')->filter()->values(),
        ]);
    }
    public function edit(Coin $coin) { return view('admin.coins.edit', ['item' => $coin]); }
    public function update(Request $r, Coin $coin) {
        $coin->update($r->validate([
            'status' => 'required|in:draft,pending,published,rejected',
            'reject_reason' => 'nullable|string|max:500',
        ]));
        return back()->with('success','تم التحديث');
    }
    public function destroy(Coin $coin) { $coin->delete(); return back(); }
    public function create() { abort(404); } public function store() { abort(404); } public function show() { abort(404); }
}
