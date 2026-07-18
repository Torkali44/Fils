@extends('layouts.admin') @section('title','البانرات')
@section('content')
<div class="mb-4"><a href="{{ route('admin.banners.create') }}" class="btn-primary">+ بانر جديد</a></div>
@include('admin.partials.filter', ['placeholder' => 'ابحث بعنوان البانر...', 'selects' => [
    ['name'=>'media_type', 'label'=>'النوع', 'options'=>['image'=>'صورة','video'=>'فيديو']],
    ['name'=>'is_active', 'label'=>'الحالة', 'options'=>['1'=>'مفعّل','0'=>'موقوف']],
]])
<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-fils-green text-white"><tr><th class="p-3 text-right">المعاينة</th><th>العنوان</th><th>النوع</th><th>مفعّل</th><th>الترتيب</th><th></th></tr></thead>
        <tbody>
        @forelse($banners as $b)
            <tr class="border-t text-center">
                <td class="p-3">
                    @if($b->media_type==='image')
                        <img src="{{ Str::startsWith($b->media_url,'http') ? $b->media_url : asset('storage/'.$b->media_url) }}" class="w-24 h-12 object-cover rounded inline-block">
                    @else
                        <span class="chip">🎬 فيديو</span>
                    @endif
                </td>
                <td class="font-semibold">{{ $b->title ?? '—' }}</td>
                <td>{{ $b->media_type==='image' ? 'صورة' : 'فيديو' }}</td>
                <td>{!! $b->is_active ? '✅' : '⛔' !!}</td>
                <td>{{ $b->sort }}</td>
                <td class="py-2">
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('admin.banners.edit',$b) }}" class="text-fils-gold font-semibold">تعديل</a>
                        <form method="POST" action="{{ route('admin.banners.destroy',$b) }}" onsubmit="return confirm('حذف؟')">@csrf @method('DELETE')<button class="text-red-600">حذف</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-8 text-center text-fils-ink/50">لا توجد بانرات.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $banners->links() }}</div>
@endsection
