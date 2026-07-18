@extends('layouts.admin') @section('title', $banner->exists ? 'تعديل بانر' : 'بانر جديد')
@section('content')
<form method="POST" action="{{ $banner->exists ? route('admin.banners.update',$banner) : route('admin.banners.store') }}" enctype="multipart/form-data" class="card p-6 grid md:grid-cols-2 gap-4">
@csrf @if($banner->exists) @method('PUT') @endif
<div><label class="label">العنوان</label><input name="title" value="{{ old('title',$banner->title) }}" class="input"></div>
<div><label class="label">العنوان الفرعي</label><input name="subtitle" value="{{ old('subtitle',$banner->subtitle) }}" class="input"></div>
<div><label class="label">نوع الميديا</label>
    <select name="media_type" class="input"><option value="image" @selected($banner->media_type==='image')>صورة</option><option value="video" @selected($banner->media_type==='video')>فيديو</option></select>
</div>
<div><label class="label">رابط فيديو (اختياري)</label><input name="media_url" value="{{ old('media_url',$banner->media_url) }}" class="input" placeholder="https://..."></div>
<div><label class="label">أو ارفع صورة</label><input type="file" name="media_file" class="input"></div>
<div><label class="label">رابط عند الضغط</label><input name="link_url" value="{{ old('link_url',$banner->link_url) }}" class="input"></div>
<div><label class="label">الترتيب</label><input type="number" name="sort" value="{{ old('sort',$banner->sort) }}" class="input"></div>
<div class="flex items-end"><label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked($banner->is_active ?? true)> مفعّل</label></div>
<div class="md:col-span-2 flex justify-end"><button class="btn-primary">حفظ</button></div>
</form>
@endsection
