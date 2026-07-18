@extends('layouts.admin') @section('title', $item->exists ? 'تعديل مستخدم' : 'إضافة مستخدم')
@section('content')
<form method="POST" action="{{ $item->exists ? route('admin.users.update',$item) : route('admin.users.store') }}" class="card p-6 grid md:grid-cols-2 gap-4">
@csrf @if($item->exists) @method('PUT') @endif

<div>
    <label class="label">الاسم</label>
    <input name="name" value="{{ old('name',$item->name) }}" class="input" required>
</div>
<div>
    <label class="label">اسم المتجر (للبائع)</label>
    <input name="shop_name" value="{{ old('shop_name',$item->shop_name) }}" class="input">
</div>
<div>
    <label class="label">رمز الدولة</label>
    <input name="country_code" value="{{ old('country_code',$item->country_code ?? '+20') }}" class="input" required>
</div>
<div>
    <label class="label">رقم الهاتف</label>
    <input name="phone" value="{{ old('phone',$item->phone) }}" class="input" required>
</div>
<div>
    <label class="label">كلمة السر {{ $item->exists ? '(اتركها فارغة للإبقاء عليها)' : '' }}</label>
    <input name="password" type="password" class="input" {{ $item->exists ? '' : 'required' }}>
</div>
<div>
    <label class="label">الأدوار</label>
    <div class="flex flex-wrap gap-4 mt-2">
        @foreach($roles as $role)
            <label class="flex items-center gap-2">
                <input type="checkbox" name="roles[]" value="{{ $role->id }}" @checked(collect(old('roles', $item->exists ? $item->roles->pluck('id')->all() : []))->contains($role->id))>
                {{ $role->label_ar }}
            </label>
        @endforeach
    </div>
</div>
<div class="flex items-end">
    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active ?? true))> الحساب مفعّل</label>
</div>

@if($errors->any())<div class="md:col-span-2 text-red-600 text-sm">{{ $errors->first() }}</div>@endif
<div class="md:col-span-2 flex justify-end gap-3">
    <a href="{{ route('admin.users.index') }}" class="btn-ghost">إلغاء</a>
    <button class="btn-primary">حفظ</button>
</div>
</form>
@endsection
