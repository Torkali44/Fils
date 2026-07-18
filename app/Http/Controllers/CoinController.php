<?php
namespace App\Http\Controllers;

use App\Models\Coin;

class CoinController extends Controller {
    public function show(Coin $coin) {
        abort_unless($coin->status === 'published', 404);
        $coin->increment('views');
        $coin->load('images','seller','category','subSection','country','denomination');
        return view('coin.show', compact('coin'));
    }
}
