<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller {
    public function index(Request $r)  {
        $items = User::with('roles')
            ->when($r->q, fn($q) => $q->where('name', 'like', '%'.$r->q.'%')
                ->orWhere('phone', 'like', '%'.$r->q.'%')
                ->orWhere('shop_name', 'like', '%'.$r->q.'%'))
            ->when($r->role, fn($q) => $q->whereHas('roles', fn($rl) => $rl->where('name', $r->role)))
            ->latest()->paginate(30)->withQueryString();
        return view('admin.users.index', ['items' => $items, 'roles' => Role::all()]);
    }
    public function create() { return view('admin.users.form', ['item' => new User(), 'roles' => Role::all()]); }
    public function edit(User $user) { return view('admin.users.form', ['item' => $user, 'roles' => Role::all()]); }

    public function store(Request $r) { return $this->save($r, new User()); }
    public function update(Request $r, User $user) { return $this->save($r, $user); }

    private function save(Request $r, User $item) {
        $data = $r->validate([
            'name'         => 'required|string|max:120',
            'country_code' => 'required|string|max:5',
            'phone'        => 'required|string|max:20',
            'shop_name'    => 'nullable|string|max:150',
            'password'     => 'nullable|string|min:6',
            'is_active'    => 'nullable|boolean',
            'roles'        => 'array',
            'roles.*'      => 'exists:roles,id',
        ]);
        $item->name = $data['name'];
        $item->country_code = $data['country_code'];
        $item->phone = $data['phone'];
        $item->shop_name = $data['shop_name'] ?? null;
        $item->is_active = $r->boolean('is_active');
        if (!empty($data['password'])) $item->password = Hash::make($data['password']);
        $item->save();
        if ($r->has('roles')) $item->roles()->sync($data['roles'] ?? []);
        return redirect()->route('admin.users.index')->with('success','تم الحفظ');
    }
    public function destroy(User $user) { $user->delete(); return back()->with('success','تم الحذف'); }
}
