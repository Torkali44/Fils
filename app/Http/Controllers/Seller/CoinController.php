<?php
namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\{Coin, Category, SubSection, Country, Denomination, CoinImage};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CoinController extends Controller {
    public function index() {
        $items = Coin::where('seller_id',auth()->id())->latest()->paginate(20);
        return view('seller.coins.index', compact('items'));
    }
    public function create() { return $this->form(new Coin()); }
    public function edit(Coin $coin) { $this->authorize($coin); return $this->form($coin); }

    private function form(Coin $item) {
        return view('seller.coins.form', [
            'item'          => $item,
            'categories'    => Category::orderBy('sort')->get(),
            'subSections'   => SubSection::get(),
            'countries'     => Country::orderBy('name_ar')->get(),
            'denominations' => Denomination::orderBy('name_ar')->get(),
        ]);
    }

    public function store(Request $r) { return $this->save($r, new Coin()); }
    public function update(Request $r, Coin $coin) { $this->authorize($coin); return $this->save($r, $coin); }

    private function save(Request $r, Coin $coin) {
        $data = $r->validate([
            'title_ar' => 'required|string|max:200',
            'category_id'    => 'required|exists:categories,id',
            'sub_section_id' => 'required|exists:sub_sections,id',
            'country_id'     => 'required|exists:countries,id',
            'denomination_id'=> 'nullable|exists:denominations,id',
            'description' => 'nullable|string',
            'issue' => 'nullable|string|max:120',
            'ruler' => 'nullable|string|max:120',
            'year_issued'   => 'nullable|integer|min:0|max:2100',
            'year_withdrawn'=> 'nullable|integer|min:0|max:2100',
            'face_value'   => 'nullable|numeric',
            'currency_code'=> 'nullable|string|max:8',
            'serial_number'=> 'nullable|string|max:120',
            'printer'   => 'nullable|string|max:120',
            'material'  => 'nullable|string|max:120',
            'grade'     => 'nullable|string|max:60',
            'weight_g'  => 'nullable|numeric',
            'dimensions'=> 'nullable|string|max:120',
            'for_sale'  => 'nullable|boolean',
            'price'     => 'nullable|numeric|required_if:for_sale,1',
            'stock'     => 'nullable|integer|min:0',
            'video_url' => 'nullable|url',
            'images.*'  => 'nullable|image|max:5120',
        ]);
        // Ensure the chosen sub-section actually belongs to the chosen category.
        $subBelongs = SubSection::where('id', $data['sub_section_id'])
            ->where('category_id', $data['category_id'])->exists();
        if (!$subBelongs) {
            return back()->withInput()->withErrors(['sub_section_id' => 'القسم الفرعي المختار لا يتبع القسم الرئيسي.']);
        }

        $data['seller_id'] = auth()->id();
        $data['for_sale']  = $r->boolean('for_sale');
        $data['status']    = 'pending';
        $data['slug']      = Str::slug($data['title_ar']).'-'.Str::random(6);
        $coin->fill($data)->save();

        if ($r->hasFile('images')) {
            foreach ($r->file('images') as $i => $file) {
                CoinImage::create([
                    'coin_id' => $coin->id,
                    'path'    => $file->store('coins','public'),
                    'sort'    => $i,
                ]);
            }
        }
        return redirect()->route('seller.coins.index')->with('success','تم الحفظ. في انتظار مراجعة الإدارة.');
    }

    public function destroy(Coin $coin) { $this->authorize($coin); $coin->delete(); return back()->with('success','تم الحذف'); }
    public function show(Coin $coin) { $this->authorize($coin); return redirect()->route('seller.coins.edit', $coin); }

    private function authorize(Coin $coin): void { abort_if($coin->seller_id !== auth()->id(), 403); }
}
