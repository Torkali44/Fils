@extends('layouts.admin') @section('title','طلب '.$order->reference)
@section('content')
<div class="card p-6">
<div class="mb-4">العميل: {{ $order->user->name }} — {{ $order->user->fullPhone() }}</div>
<form method="POST" action="{{ route('admin.orders.update',$order) }}" class="flex gap-3 items-end mb-6">@csrf @method('PUT')
<div><label class="label">الحالة</label>
<select name="status" class="input">
    @foreach(['pending','paid','shipped','delivered','cancelled'] as $s)
    <option value="{{ $s }}" @selected($order->status===$s)>{{ $s }}</option>
    @endforeach
</select></div>
<button class="btn-primary">تحديث</button>
</form>
<table class="w-full text-sm"><thead class="bg-fils-green text-white"><tr><th class="p-3 text-right">المنتج</th><th>السعر</th><th>الكمية</th><th>الإجمالي</th></tr></thead>
<tbody>
@foreach($order->items as $it)
<tr class="border-t text-center"><td class="p-3 text-right">{{ $it->title_snapshot }}</td><td>{{ number_format($it->price,2) }}</td><td>{{ $it->qty }}</td><td>{{ number_format($it->price*$it->qty,2) }}</td></tr>
@endforeach
</tbody></table>
<div class="mt-4 text-left font-display text-xl text-fils-green">الإجمالي: {{ number_format($order->total,2) }}</div>
</div>
@endsection
