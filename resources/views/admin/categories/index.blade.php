@extends('layouts.admin') @section('title','الأقسام الرئيسية')
@section('content')
<div class="mb-4"><a href="{{ route('admin.categories.create') }}" class="btn-primary">+ قسم جديد</a></div>
@include('admin.partials.filter', ['placeholder' => 'ابحث باسم القسم...'])
<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-fils-green text-white"><tr><th class="p-3 text-right">الاسم</th><th>الأيقونة</th><th>الترتيب</th><th>مفعّل</th><th></th></tr></thead>
        <tbody>
        @forelse($items as $it)
            <tr class="border-t text-center">
                <td class="p-3 text-right font-semibold">{{ $it->name_ar }}</td>
                <td class="text-2xl">{{ $it->icon }}</td>
                <td>{{ $it->sort }}</td>
                <td>{!! $it->is_active ? '✅' : '⛔' !!}</td>
                <td class="py-2">
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('admin.categories.edit',$it) }}" class="text-fils-gold font-semibold">تعديل</a>
                        <form method="POST" action="{{ route('admin.categories.destroy',$it) }}" onsubmit="return confirm('حذف القسم وكل ما يتبعه؟')">@csrf @method('DELETE')<button class="text-red-600">حذف</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-8 text-center text-fils-ink/50">لا توجد أقسام.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
