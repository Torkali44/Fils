<?php
namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Coin;
use Illuminate\Http\Request;

class CartController extends Controller {
    public function index() {
        $items = auth()->user()->cartItems()->with('coin.images')->get();
        return view('cart.index', compact('items'));
    }
    public function add(Request $r, Coin $coin) {
        abort_unless($coin->for_sale && $coin->stock > 0, 422, 'العملة غير متاحة للبيع.');
        CartItem::updateOrCreate(
            ['user_id'=>auth()->id(),'coin_id'=>$coin->id],
            ['qty'=> min($coin->stock, ($r->integer('qty') ?: 1))]
        );
        return back()->with('success','تمت الإضافة للسلة');
    }
    public function update(Request $r, CartItem $item) {
        abort_if($item->user_id !== auth()->id(), 403);
        $item->update(['qty' => max(1, min($item->coin->stock, $r->integer('qty')))]);
        return back();
    }
    public function remove(CartItem $item) {
        abort_if($item->user_id !== auth()->id(), 403);
        $item->delete();
        return back();
    }
}
