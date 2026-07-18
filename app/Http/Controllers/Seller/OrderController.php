<?php
namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;

class OrderController extends Controller {
    public function index() {
        $items = OrderItem::where('seller_id',auth()->id())->with('order.user','coin')->latest()->paginate(30);
        return view('seller.orders.index', compact('items'));
    }
}
