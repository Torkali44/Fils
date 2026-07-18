<?php
namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Coin;
use App\Models\OrderItem;

class DashboardController extends Controller {
    public function index() {
        $sellerId = auth()->id();
        $stats = [
            'coins'     => Coin::where('seller_id',$sellerId)->count(),
            'published' => Coin::where('seller_id',$sellerId)->where('status','published')->count(),
            'pending'   => Coin::where('seller_id',$sellerId)->where('status','pending')->count(),
            'sold'      => OrderItem::where('seller_id',$sellerId)->sum('qty'),
            'revenue'   => OrderItem::where('seller_id',$sellerId)->sum(\DB::raw('price*qty')),
        ];
        $latestCoins = Coin::where('seller_id',$sellerId)->latest()->take(10)->get();
        return view('seller.dashboard', compact('stats','latestCoins'));
    }
}
