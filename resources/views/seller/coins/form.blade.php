@extends('layouts.seller') @section('title', $item->exists ? 'تعديل عملة' : 'إضافة عملة')
@section('content')
<form method="POST" enctype="multipart/form-data"
      action="{{ $item->exists ? route('seller.coins.update',$item) : route('seller.coins.store') }}"
      class="card p-6 grid md:grid-cols-2 gap-4"
      x-data="{ cat: '{{ old('category_id',$item->category_id) }}' }">
@csrf @if($item->exists) @method('PUT') @endif

<div class="md:col-span-2"><label class="label">العنوان *</label><input name="title_ar" value="{{ old('title_ar',$item->title_ar) }}" class="input" required></div>

<div><label class="label">القسم الرئيسي *</label>
<select name="category_id" x-model="cat" class="input" required>
    <option value="">— اختر —</option>
    @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$item->category_id)==$c->id)>{{ $c->name_ar }}</option>@endforeach
</select></div>
<div><label class="label">القسم الفرعي *</label>
<select name="sub_section_id" class="input" required>
    @foreach($subSections as $s)
        <option value="{{ $s->id }}" data-cat="{{ $s->category_id }}" x-show="cat == '{{ $s->category_id }}'" @selected(old('sub_section_id',$item->sub_section_id)==$s->id)>{{ $s->name_ar }} ({{ ['sale'=>'بيع','display'=>'عرض','info'=>'معلومات'][$s->type] ?? $s->type }})</option>
    @endforeach
</select></div>
<div><label class="label">الدولة *</label>
<select name="country_id" class="input" required>
    @foreach($countries as $co)<option value="{{ $co->id }}" @selected(old('country_id',$item->country_id)==$co->id)>{{ $co->name_ar }}</option>@endforeach
</select></div>
<div><label class="label">الفئة</label>
<select name="denomination_id" class="input">
    <option value="">—</option>
    @foreach($denominations as $d)<option value="{{ $d->id }}" @selected(old('denomination_id',$item->denomination_id)==$d->id)>{{ $d->name_ar }}</option>@endforeach
</select></div>

<div><label class="label">الإصدار</label><input name="issue" value="{{ old('issue',$item->issue) }}" class="input"></div>
<div><label class="label">الحاكم / الرئيس</label><input name="ruler" value="{{ old('ruler',$item->ruler) }}" class="input"></div>
<div><label class="label">سنة الإصدار</label><input type="number" name="year_issued" value="{{ old('year_issued',$item->year_issued) }}" class="input"></div>
<div><label class="label">سنة الاختفاء</label><input type="number" name="year_withdrawn" value="{{ old('year_withdrawn',$item->year_withdrawn) }}" class="input"></div>
<div><label class="label">القيمة الاسمية</label><input name="face_value" value="{{ old('face_value',$item->face_value) }}" class="input"></div>
<div><label class="label">رمز العملة</label><input name="currency_code" value="{{ old('currency_code',$item->currency_code) }}" class="input"></div>
<div><label class="label">الرقم التسلسلي</label><input name="serial_number" value="{{ old('serial_number',$item->serial_number) }}" class="input"></div>
<div><label class="label">الطابعة</label><input name="printer" value="{{ old('printer',$item->printer) }}" class="input"></div>
<div><label class="label">الخامة</label><input name="material" value="{{ old('material',$item->material) }}" class="input"></div>
<div><label class="label">الحالة (Grade)</label><input name="grade" value="{{ old('grade',$item->grade) }}" class="input"></div>
<div><label class="label">الوزن (جم)</label><input name="weight_g" value="{{ old('weight_g',$item->weight_g) }}" class="input"></div>
<div><label class="label">المقاسات</label><input name="dimensions" value="{{ old('dimensions',$item->dimensions) }}" class="input"></div>

<div class="md:col-span-2"><label class="label">الوصف</label><textarea name="description" class="input" rows="4">{{ old('description',$item->description) }}</textarea></div>

<div><label class="label">للبيع؟</label>
<label class="flex items-center gap-2"><input type="checkbox" name="for_sale" value="1" @checked(old('for_sale',$item->for_sale))> نعم</label></div>
<div><label class="label">السعر</label><input name="price" value="{{ old('price',$item->price) }}" class="input"></div>
<div><label class="label">الكمية</label><input type="number" name="stock" value="{{ old('stock',$item->stock ?? 1) }}" class="input"></div>
<div><label class="label">رابط فيديو</label><input name="video_url" value="{{ old('video_url',$item->video_url) }}" class="input"></div>

<div class="md:col-span-2"><label class="label">صور (يمكن رفع أكثر من صورة)</label>
<input type="file" name="images[]" multiple class="input"></div>

<div class="md:col-span-2 flex justify-end"><button class="btn-primary">حفظ</button></div>
</form>
@endsection
