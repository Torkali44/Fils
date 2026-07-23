<?php
namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Coin;
use App\Models\Country;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller {
    public function index() {
        $banners    = Banner::active()->get();
        $categories = Category::where('is_active', true)->orderBy('sort')->withCount('coins')->get();
        $featured   = Coin::published()->latest()->take(8)->with('images','country','denomination','category')->get();
        $forSale    = Coin::published()->forSale()->latest()->take(8)->with('images','country','denomination','category')->get();

        $stats = [
            'coins'      => Coin::published()->count(),
            'countries'  => Country::count(),
            'members'    => User::count(),
            'categories' => Category::where('is_active', true)->count(),
        ];

        return view('home.index', compact('banners','categories','featured','forSale','stats'));
    }

    public function search(Request $request) {
        $q = trim((string) $request->q);
        $tokens = preg_split('/\s+/', $q, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $coins = Coin::published()
            ->when(count($tokens) > 0, function ($query) use ($tokens) {
                foreach ($tokens as $token) {
                    $like = '%'.$token.'%';
                    $query->where(function ($w) use ($like) {
                        $w->where('title_ar', 'like', $like)
                          ->orWhere('description', 'like', $like)
                          ->orWhere('issue', 'like', $like)
                          ->orWhere('ruler', 'like', $like)
                          ->orWhere('material', 'like', $like)
                          ->orWhere('serial_number', 'like', $like)
                          ->orWhere('currency_code', 'like', $like)
                          ->orWhereHas('category', fn($c) => $c->where('name_ar', 'like', $like)->orWhere('name_en', 'like', $like))
                          ->orWhereHas('country', fn($c) => $c->where('name_ar', 'like', $like)->orWhere('name_en', 'like', $like))
                          ->orWhereHas('denomination', fn($c) => $c->where('name_ar', 'like', $like));
                    });
                }
            })
            ->when($request->filled('for_sale'), fn($query) => $query->where('for_sale', (bool) $request->for_sale))
            ->latest()->with('images','country','denomination','category')
            ->paginate(24)->withQueryString();

        return view('home.search', compact('coins', 'q'));
    }
}
