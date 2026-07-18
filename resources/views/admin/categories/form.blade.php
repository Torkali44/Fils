@extends('layouts.admin') @section('title', $item->exists ? 'تعديل قسم' : 'إضافة قسم')
@section('content')
<form method="POST" action="{{ $item->exists ? route('admin.categories.update',$item) : route('admin.categories.store') }}" class="card p-6 grid md:grid-cols-2 gap-4">
@csrf @if($item->exists) @method('PUT') @endif

<div>
    <label class="label">الاسم بالعربية</label>
    <input name="name_ar" value="{{ old('name_ar',$item->name_ar) }}" class="input" required>
</div>
<div>
    <label class="label">الاسم بالإنجليزية</label>
    <input name="name_en" value="{{ old('name_en',$item->name_en) }}" class="input">
</div>
<div>
    <label class="label">الأيقونة (رمز تعبيري)</label>
    <input name="icon" value="{{ old('icon',$item->icon) }}" class="input" placeholder="🪙">
</div>
<div>
    <label class="label">المعرّف (slug)</label>
    <input name="slug" value="{{ old('slug',$item->slug) }}" class="input" placeholder="يُترك فارغًا للتوليد التلقائي">
</div>
<div>
    <label class="label">الترتيب</label>
    <input name="sort" type="number" value="{{ old('sort',$item->sort ?? 0) }}" class="input">
</div>
<div class="flex items-end">
    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active ?? true))> مفعّل</label>
</div>

@if($errors->any())<div class="md:col-span-2 text-red-600 text-sm">{{ $errors->first() }}</div>@endif
<div class="md:col-span-2 flex justify-end gap-3">
    <a href="{{ route('admin.categories.index') }}" class="btn-ghost">إلغاء</a>
    <button class="btn-primary">حفظ</button>
</div>
</form>
@endsection
