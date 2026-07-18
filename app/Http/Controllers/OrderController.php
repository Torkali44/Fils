<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller {
    public function index() {
        $orders = auth()->user()->orders()->latest()->paginate(20);
        return view('orders.index', compact('orders'));
    }
    public function show(Order $order) {
        abort_if($order->user_id !== auth()->id() && ! auth()->user()->isAdmin(), 403);
        $order->load('items.coin.images');
        return view('orders.show', compact('order'));
    }
    public function checkout(Request $r) {
        $data = $r->validate([
            'shipping_name'    => ['required','string','max:120'],
            'shipping_phone'   => ['required','string','max:20'],
            'country_code'     => ['required','string','max:5'],
            'shipping_address' => ['required','string','max:500'],
            'notes'            => ['nullable','string','max:500'],
        ]);
        $items = auth()->user()->cartItems()->with('coin')->get();
        abort_if($items->isEmpty(), 422, 'السلة فارغة');

        $order = DB::transaction(function () use ($items, $data) {
            $subtotal = $items->sum(fn($i)=>$i->lineTotal());
            $order = Order::create([
                'reference' => 'FILS-'.strtoupper(Str::random(8)),
                'user_id'   => auth()->id(),
                'subtotal'  => $subtotal,
                'shipping'  => 0,
                'total'     => $subtotal,
                'status'    => 'pending',
                ...$data,
            ]);
            foreach ($items as $i) {
                OrderItem::create([
                    'order_id'  => $order->id,
                    'coin_id'   => $i->coin_id,
                    'seller_id' => $i->coin->seller_id,
                    'title_snapshot' => $i->coin->title_ar,
                    'price'     => $i->coin->price,
                    'qty'       => $i->qty,
                ]);
                $i->coin->decrement('stock', $i->qty);
            }
            auth()->user()->cartItems()->delete();
            return $order;
        });
        return redirect()->route('orders.show', $order)->with('success','تم إنشاء الطلب');
    }
}
