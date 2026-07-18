@extends('layouts.admin') @section('title','الأقسام الفرعية')
@section('content')
<div class="mb-4"><a href="{{ route('admin.subsections.create') }}" class="btn-primary">+ فرع جديد</a></div>
@include('admin.partials.filter', ['placeholder' => 'ابحث باسم الفرع...', 'selects' => [
    ['name'=>'category_id', 'label'=>'القسم', 'options'=>$categories->pluck('name_ar','id')->all()],
    ['name'=>'type', 'label'=>'النوع', 'options'=>['sale'=>'بيع','display'=>'عرض','info'=>'معلومات']],
]])
<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-fils-green text-white"><tr><th class="p-3 text-right">الاسم</th><th>القسم</th><th>النوع</th><th>مفعّل</th><th></th></tr></thead>
        <tbody>
        @forelse($items as $it)
            <tr class="border-t text-center">
                <td class="p-3 text-right font-semibold">{{ $it->name_ar }}</td>
                <td>{{ $it->category->name_ar ?? '—' }}</td>
                <td><span class="chip">{{ ['sale'=>'بيع','display'=>'عرض','info'=>'معلومات'][$it->type] ?? $it->type }}</span></td>
                <td>{!! $it->is_active ? '✅' : '⛔' !!}</td>
                <td class="py-2">
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('admin.subsections.edit',$it) }}" class="text-fils-gold font-semibold">تعديل</a>
                        <form method="POST" action="{{ route('admin.subsections.destroy',$it) }}" onsubmit="return confirm('حذف؟')">@csrf @method('DELETE')<button class="text-red-600">حذف</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-8 text-center text-fils-ink/50">لا توجد فروع.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
