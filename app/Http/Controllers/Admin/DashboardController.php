<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Coin, Order, Banner};

class DashboardController extends Controller {
    public function index() {
        $stats = [
            'users'    => User::count(),
            'sellers'  => User::whereHas('roles', fn($q)=>$q->where('name','seller'))->count(),
            'coins'    => Coin::count(),
            'pending'  => Coin::where('status','pending')->count(),
            'orders'   => Order::count(),
            'revenue'  => Order::where('status','paid')->sum('total'),
        ];
        $latestOrders = Order::latest()->take(10)->with('user')->get();
        $pendingCoins = Coin::where('status','pending')->latest()->take(10)->get();
        return view('admin.dashboard', compact('stats','latestOrders','pendingCoins'));
    }
}
