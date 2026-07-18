@extends('layouts.admin') @section('title','مراجعة العملات')
@section('content')
@php
    $statusMap = ['draft'=>['مسودة','bg-gray-100 text-gray-700'],'pending'=>['بانتظار','bg-amber-100 text-amber-700'],'published'=>['منشورة','bg-green-100 text-green-700'],'rejected'=>['مرفوضة','bg-red-100 text-red-700']];
@endphp
@include('admin.partials.filter', ['placeholder' => 'ابحث بالاسم أو الرقم التسلسلي...', 'selects' => [
    ['name'=>'status', 'label'=>'الحالة', 'options'=>['draft'=>'مسودة','pending'=>'بانتظار','published'=>'منشورة','rejected'=>'مرفوضة']],
    ['name'=>'category_id', 'label'=>'القسم', 'options'=>$categories->pluck('name_ar','id')->all()],
    ['name'=>'country_id', 'label'=>'الدولة', 'options'=>$countries->pluck('name_ar','id')->all()],
    ['name'=>'denomination_id', 'label'=>'الفئة', 'options'=>$denominations->mapWithKeys(fn($d)=>[$d->id => $d->name_ar.' — '.($d->country->name_ar ?? '')])->all()],
    ['name'=>'grade', 'label'=>'الدرجة', 'options'=>$grades->mapWithKeys(fn($g)=>[$g=>$g])->all()],
    ['name'=>'for_sale', 'label'=>'النوع', 'options'=>['1'=>'للبيع','0'=>'للعرض']],
]])
<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-fils-green text-white">
            <tr>
                <th class="p-3 text-right">العملة</th>
                <th>البائع</th>
                <th>القسم / الدولة</th>
                <th>النوع</th>
                <th>السعر</th>
                <th>الحالة</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($items as $it)
            <tr class="border-t text-center">
                <td class="p-3 text-right">
                    <div class="flex items-center gap-2">
                        @if($it->cover())<img src="{{ asset('storage/'.$it->cover()) }}" class="w-10 h-10 rounded object-cover">@endif
                        <span class="font-semibold">{{ $it->title_ar }}</span>
                    </div>
                </td>
                <td>{{ $it->seller->shop_name ?? $it->seller->name ?? '—' }}</td>
                <td class="text-xs">{{ $it->category->name_ar ?? '' }} · {{ $it->country->name_ar ?? '' }}</td>
                <td>{!! $it->for_sale ? '<span class="chip !bg-fils-green !text-white">بيع</span>' : '<span class="chip">عرض</span>' !!}</td>
                <td>{{ $it->for_sale && $it->price ? number_format($it->price,2) : '—' }}</td>
                <td>
                    @php([$lbl,$cls] = $statusMap[$it->status] ?? [$it->status,'bg-gray-100'])
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $cls }}">{{ $lbl }}</span>
                </td>
                <td class="py-2">
                    <div class="flex gap-3 justify-center">
                        <a href="{{ route('admin.coins.edit',$it) }}" class="text-fils-gold font-semibold">مراجعة</a>
                        <a href="{{ route('coin.show',$it) }}" target="_blank" class="text-fils-green">عرض</a>
                        <form method="POST" action="{{ route('admin.coins.destroy',$it) }}" onsubmit="return confirm('حذف هذه العملة؟')">@csrf @method('DELETE')<button class="text-red-600">حذف</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="p-8 text-center text-fils-ink/50">لا توجد عملات.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
