@extends('layouts.admin') @section('title', $item->exists ? 'تعديل فئة' : 'إضافة فئة')
@section('content')
<form method="POST" action="{{ $item->exists ? route('admin.denominations.update',$item) : route('admin.denominations.store') }}" class="card p-6 grid md:grid-cols-2 gap-4">
@csrf @if($item->exists) @method('PUT') @endif

<div>
    <label class="label">الاسم بالعربية</label>
    <input name="name_ar" value="{{ old('name_ar',$item->name_ar) }}" class="input" placeholder="مثال: 5 جنيه" required>
</div>
<div>
    <label class="label">القسم الرئيسي</label>
    <select name="category_id" class="input" required>
        <option value="">— اختر —</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(old('category_id',$item->category_id)==$c->id)>{{ $c->name_ar }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="label">الدولة</label>
    <select name="country_id" class="input" required>
        <option value="">— اختر —</option>
        @foreach($countries as $c)
            <option value="{{ $c->id }}" @selected(old('country_id',$item->country_id)==$c->id)>{{ $c->name_ar }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="label">القيمة الاسمية</label>
    <input name="face_value" type="number" step="0.01" value="{{ old('face_value',$item->face_value) }}" class="input">
</div>
<div>
    <label class="label">رمز العملة</label>
    <input name="currency_code" value="{{ old('currency_code',$item->currency_code) }}" class="input" placeholder="EGP">
</div>
<div>
    <label class="label">المعرّف (slug)</label>
    <input name="slug" value="{{ old('slug',$item->slug) }}" class="input" placeholder="يُترك فارغًا للتوليد التلقائي">
</div>

@if($errors->any())<div class="md:col-span-2 text-red-600 text-sm">{{ $errors->first() }}</div>@endif
<div class="md:col-span-2 flex justify-end gap-3">
    <a href="{{ route('admin.denominations.index') }}" class="btn-ghost">إلغاء</a>
    <button class="btn-primary">حفظ</button>
</div>
</form>
@endsection
