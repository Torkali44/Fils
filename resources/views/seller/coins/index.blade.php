@extends('layouts.seller') @section('title','منتجاتي')
@section('content')
@php
    $statusMap = ['draft'=>['مسودة','bg-gray-100 text-gray-700'],'pending'=>['بانتظار','bg-amber-100 text-amber-700'],'published'=>['منشورة','bg-green-100 text-green-700'],'rejected'=>['مرفوضة','bg-red-100 text-red-700']];
@endphp
<div class="mb-4 flex items-center justify-between">
    <h2 class="font-display text-xl text-fils-green">منتجاتي</h2>
    <a href="{{ route('seller.coins.create') }}" class="btn-primary">+ عملة جديدة</a>
</div>
<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-fils-green text-white">
            <tr><th class="p-3 text-right">العنوان</th><th>الحالة</th><th>النوع</th><th>السعر</th><th>الكمية</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($items as $c)
            <tr class="border-t text-center">
                <td class="p-3 text-right">
                    <div class="flex items-center gap-2">
                        @if($c->cover())<img src="{{ asset('storage/'.$c->cover()) }}" class="w-10 h-10 rounded object-cover">@endif
                        <span class="font-semibold">{{ $c->title_ar }}</span>
                    </div>
                </td>
                <td>
                    @php([$lbl,$cls] = $statusMap[$c->status] ?? [$c->status,'bg-gray-100'])
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $cls }}">{{ $lbl }}</span>
                    @if($c->status==='rejected' && $c->reject_reason)<div class="text-xs text-red-600 mt-1">{{ $c->reject_reason }}</div>@endif
                </td>
                <td>{!! $c->for_sale ? '<span class="chip !bg-fils-green !text-white">بيع</span>' : '<span class="chip">عرض</span>' !!}</td>
                <td>{{ $c->price ? number_format($c->price,2) : '—' }}</td>
                <td>{{ $c->stock }}</td>
                <td class="py-2">
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('seller.coins.edit',$c) }}" class="text-fils-gold font-semibold">تعديل</a>
                        <form method="POST" action="{{ route('seller.coins.destroy',$c) }}" onsubmit="return confirm('حذف هذه العملة؟')">@csrf @method('DELETE')<button class="text-red-600">حذف</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-8 text-center text-fils-ink/50">لم تُضف أي عملات بعد.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
