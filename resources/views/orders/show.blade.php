@extends('layouts.app')
@section('title','طلب '.$order->reference)
@section('content')
<section class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="section-title mb-1">طلب {{ $order->reference }}</h1>
    <div class="text-sm text-fils-ink/60 mb-6">التاريخ: {{ $order->created_at->format('Y-m-d H:i') }} — الحالة: <span class="chip">{{ $order->status }}</span></div>
    <div class="grid md:grid-cols-3 gap-6">
        <div class="md:col-span-2 card p-6">
            @foreach($order->items as $it)
                <div class="flex items-center justify-between border-b last:border-0 py-3">
                    <div>{{ $it->title_snapshot }} <span class="text-fils-ink/50">× {{ $it->qty }}</span></div>
                    <div class="font-semibold">{{ number_format($it->price*$it->qty,2) }}</div>
                </div>
            @endforeach
            <div class="mt-4 flex justify-between font-display text-xl text-fils-green">
                <span>الإجمالي</span><span>{{ number_format($order->total,2) }}</span>
            </div>
        </div>
        <div class="card p-6 h-fit">
            <div class="font-semibold text-fils-green mb-3">بيانات الشحن</div>
            <div class="text-sm space-y-2 text-fils-ink/80">
                <div>المستلم: {{ $order->shipping_name }}</div>
                <div>الهاتف: {{ $order->country_code }} {{ $order->shipping_phone }}</div>
                <div>العنوان: {{ $order->shipping_address }}</div>
                @if($order->notes)<div>ملاحظات: {{ $order->notes }}</div>@endif
            </div>
        </div>
    </div>
</section>
@endsection
