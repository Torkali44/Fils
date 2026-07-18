<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {
    public function show() { return view('auth.login'); }

    public function login(Request $r) {
        $data = $r->validate([
            'country_code' => ['required','string','max:5'],
            'phone'        => ['required','string','max:20'],
            'password'     => ['required','string'],
        ]);
        $remember = $r->boolean('remember');
        if (Auth::attempt($data, $remember)) {
            $r->session()->regenerate();
            $user = Auth::user();
            if ($user->isAdmin())  return redirect()->route('admin.dashboard');
            if ($user->isSeller()) return redirect()->route('seller.dashboard');
            return redirect()->intended(route('home'));
        }
        return back()->withErrors(['phone' => 'بيانات الدخول غير صحيحة'])->onlyInput('country_code','phone');
    }

    public function logout(Request $r) {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home');
    }
}
