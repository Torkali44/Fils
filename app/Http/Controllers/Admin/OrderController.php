<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller {
    public function index(Request $r) {
        $items = Order::with('user')
            ->when($r->q, fn($q) => $q->where('reference', 'like', '%'.$r->q.'%')
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%'.$r->q.'%')))
            ->when($r->status, fn($q) => $q->where('status', $r->status))
            ->latest()->paginate(30)->withQueryString();
        return view('admin.orders.index', compact('items'));
    }
    public function show(Order $order) { $order->load('items.coin'); return view('admin.orders.show', ['order'=>$order]); }
    public function update(Request $r, Order $order) {
        $order->update($r->validate(['status'=>'required|in:pending,paid,shipped,delivered,cancelled']));
        return back()->with('success','تم التحديث');
    }
}
