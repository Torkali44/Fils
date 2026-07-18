@extends('layouts.admin') @section('title','مراجعة عملة')
@section('content')
<div class="card p-6">
<h2 class="font-display text-2xl text-fils-green mb-3">{{ $item->title_ar }}</h2>
<div class="text-sm text-fils-ink/70 mb-4">البائع: {{ $item->seller->name }} — {{ $item->country->name_ar ?? '' }} — {{ $item->category->name_ar ?? '' }}</div>
<form method="POST" action="{{ route('admin.coins.update',$item) }}" class="grid md:grid-cols-2 gap-4">@csrf @method('PUT')
<div><label class="label">الحالة</label>
<select name="status" class="input">
    @foreach(['draft'=>'مسودة','pending'=>'بانتظار','published'=>'منشورة','rejected'=>'مرفوضة'] as $k=>$v)
        <option value="{{ $k }}" @selected($item->status===$k)>{{ $v }}</option>
    @endforeach
</select></div>
<div><label class="label">سبب الرفض (اختياري)</label><input name="reject_reason" value="{{ $item->reject_reason }}" class="input"></div>
<div class="md:col-span-2 flex justify-end"><button class="btn-primary">حفظ</button></div>
</form>
</div>
@endsection
