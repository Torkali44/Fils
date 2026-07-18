@extends('layouts.admin') @section('title','الفئات')
@section('content')
<div class="mb-4"><a href="{{ route('admin.denominations.create') }}" class="btn-primary">+ فئة جديدة</a></div>
@include('admin.partials.filter', ['placeholder' => 'ابحث باسم الفئة...', 'selects' => [
    ['name'=>'country_id', 'label'=>'الدولة', 'options'=>$countries->pluck('name_ar','id')->all()],
    ['name'=>'category_id', 'label'=>'القسم', 'options'=>$categories->pluck('name_ar','id')->all()],
]])
<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-fils-green text-white"><tr><th class="p-3 text-right">الاسم</th><th>الدولة</th><th>القسم</th><th>العملة</th><th></th></tr></thead>
        <tbody>
        @forelse($items as $it)
            <tr class="border-t text-center">
                <td class="p-3 text-right font-semibold">{{ $it->name_ar }}</td>
                <td>{{ $it->country->name_ar ?? '—' }}</td>
                <td>{{ $it->category->name_ar ?? '—' }}</td>
                <td>{{ $it->currency_code ?? '—' }}</td>
                <td class="py-2">
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('admin.denominations.edit',$it) }}" class="text-fils-gold font-semibold">تعديل</a>
                        <form method="POST" action="{{ route('admin.denominations.destroy',$it) }}" onsubmit="return confirm('حذف؟')">@csrf @method('DELETE')<button class="text-red-600">حذف</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-8 text-center text-fils-ink/50">لا توجد فئات.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
