@extends('layouts.admin') @section('title', $item->exists ? 'تعديل دولة' : 'إضافة دولة')
@section('content')
<form method="POST" action="{{ $item->exists ? route('admin.countries.update',$item) : route('admin.countries.store') }}" class="card p-6 grid md:grid-cols-2 gap-4">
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
    <label class="label">رمز الدولة (ISO2)</label>
    <input name="iso2" value="{{ old('iso2',$item->iso2) }}" class="input" placeholder="EG" maxlength="2">
</div>
<div>
    <label class="label">العلم (رمز تعبيري)</label>
    <input name="flag" value="{{ old('flag',$item->flag) }}" class="input" placeholder="🇪🇬">
</div>
<div>
    <label class="label">المعرّف (slug)</label>
    <input name="slug" value="{{ old('slug',$item->slug) }}" class="input" placeholder="يُترك فارغًا للتوليد التلقائي">
</div>

@if($errors->any())<div class="md:col-span-2 text-red-600 text-sm">{{ $errors->first() }}</div>@endif
<div class="md:col-span-2 flex justify-end gap-3">
    <a href="{{ route('admin.countries.index') }}" class="btn-ghost">إلغاء</a>
    <button class="btn-primary">حفظ</button>
</div>
</form>
@endsection
