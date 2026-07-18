@extends('layouts.seller') @section('title','مبيعاتي')
@section('content')
<div class="card overflow-hidden"><table class="w-full text-sm">
<thead class="bg-fils-green text-white"><tr><th class="p-3 text-right">المنتج</th><th>الطلب</th><th>الكمية</th><th>الإجمالي</th><th>العميل</th></tr></thead>
<tbody>
@foreach($items as $it)
<tr class="border-t text-center">
    <td class="p-3 text-right">{{ $it->title_snapshot }}</td>
    <td class="font-mono">{{ $it->order->reference }}</td>
    <td>{{ $it->qty }}</td>
    <td>{{ number_format($it->price*$it->qty,2) }}</td>
    <td>{{ $it->order->user->name }}</td>
</tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
