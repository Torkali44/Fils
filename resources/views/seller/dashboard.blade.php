@extends('layouts.seller') @section('title','لوحة القيادة')
@section('content')
@php
    $cards = [
        ['منتجاتي', $stats['coins'], '🪙'],
        ['المنشورة', $stats['published'], '✅'],
        ['بانتظار المراجعة', $stats['pending'], '⏳'],
        ['القطع المباعة', $stats['sold'], '📦'],
        ['الإيرادات', number_format($stats['revenue'],2), '💰'],
    ];
    $statusMap = ['draft'=>['مسودة','bg-gray-100 text-gray-700'],'pending'=>['بانتظار','bg-amber-100 text-amber-700'],'published'=>['منشورة','bg-green-100 text-green-700'],'rejected'=>['مرفوضة','bg-red-100 text-red-700']];
@endphp
<div class="grid grid-cols-2 md:grid-cols-5 gap-4">
    @foreach($cards as [$label,$val,$icon])
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <div class="text-xs text-fils-ink/60">{{ $label }}</div>
                <div class="text-xl">{{ $icon }}</div>
            </div>
            <div class="font-display text-2xl text-fils-green mt-1">{{ $val }}</div>
        </div>
    @endforeach
</div>

<div class="card p-5 mt-6">
    <div class="flex items-center justify-between mb-4">
        <div class="font-semibold text-fils-green">أحدث منتجاتي</div>
        <a href="{{ route('seller.coins.create') }}" class="btn-primary !py-1.5 !px-3 text-sm">+ عملة جديدة</a>
    </div>
    <table class="w-full text-sm">
        @forelse($latestCoins as $c)
            <tr class="border-b last:border-0">
                <td class="py-2">{{ $c->title_ar }}</td>
                <td>
                    @php([$lbl,$cls] = $statusMap[$c->status] ?? [$c->status,'bg-gray-100'])
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $cls }}">{{ $lbl }}</span>
                </td>
                <td class="text-left"><a href="{{ route('seller.coins.edit',$c) }}" class="text-fils-gold">تعديل</a></td>
            </tr>
        @empty
            <tr><td class="py-6 text-center text-fils-ink/50">لا توجد منتجات بعد.</td></tr>
        @endforelse
    </table>
</div>
@endsection
