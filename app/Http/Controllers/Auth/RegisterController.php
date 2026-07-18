<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegisterController extends Controller {
    public function show() { return view('auth.register'); }

    public function register(Request $r) {
        $data = $r->validate([
            'name'         => ['required','string','max:120'],
            'country_code' => ['required','string','max:5'],
            'phone'        => ['required','string','max:20',
                Rule::unique('users')->where(fn($q)=>$q->where('country_code',$r->country_code))],
            'password'     => ['required','string','min:6','confirmed'],
            'role'         => ['required','in:user,seller'],
            'shop_name'    => ['nullable','required_if:role,seller','string','max:120'],
        ]);

        $user = User::create([
            'name'         => $data['name'],
            'country_code' => $data['country_code'],
            'phone'        => $data['phone'],
            'password'     => Hash::make($data['password']),
            'shop_name'    => $data['shop_name'] ?? null,
        ]);

        $role = Role::where('name', $data['role'])->first();
        if ($role) $user->roles()->attach($role);

        Auth::login($user);
        return $user->isSeller() ? redirect()->route('seller.dashboard') : redirect()->route('home');
    }
}
