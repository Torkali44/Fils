@extends('layouts.admin')
@section('title','لوحة القيادة')
@section('content')
@php
    $cards = [
        ['المستخدمون', $stats['users'], '👥'],
        ['البائعون', $stats['sellers'], '🏪'],
        ['العملات', $stats['coins'], '🪙'],
        ['بانتظار المراجعة', $stats['pending'], '⏳'],
        ['الطلبات', $stats['orders'], '🧾'],
        ['الإيرادات', number_format($stats['revenue'],2), '💰'],
    ];
@endphp
<div class="grid grid-cols-2 md:grid-cols-6 gap-4">
    @foreach($cards as [$label,$val,$icon])
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <div class="text-xs text-fils-ink/60">{{ $label }}</div>
                <div class="text-lg">{{ $icon }}</div>
            </div>
            <div class="font-display text-2xl text-fils-green mt-1">{{ $val }}</div>
        </div>
    @endforeach
</div>
<div class="grid md:grid-cols-2 gap-6 mt-6">
    <div class="card p-5">
        <div class="font-semibold text-fils-green mb-3">أحدث الطلبات</div>
        <table class="w-full text-sm">
            @forelse($latestOrders as $o)
                <tr class="border-b last:border-0">
                    <td class="py-2 font-mono text-xs">{{ $o->reference }}</td>
                    <td>{{ $o->user->name }}</td>
                    <td class="text-left"><a href="{{ route('admin.orders.show',$o) }}" class="text-fils-green font-semibold">{{ number_format($o->total,2) }}</a></td>
                </tr>
            @empty
                <tr><td class="py-6 text-center text-fils-ink/50">لا توجد طلبات.</td></tr>
            @endforelse
        </table>
    </div>
    <div class="card p-5">
        <div class="font-semibold text-fils-green mb-3">عملات بانتظار الموافقة</div>
        <table class="w-full text-sm">
            @forelse($pendingCoins as $c)
                <tr class="border-b last:border-0"><td class="py-2">{{ $c->title_ar }}</td><td class="text-left"><a class="text-fils-gold font-semibold" href="{{ route('admin.coins.edit',$c) }}">مراجعة</a></td></tr>
            @empty
                <tr><td class="py-6 text-center text-fils-ink/50">لا توجد عملات بانتظار المراجعة.</td></tr>
            @endforelse
        </table>
    </div>
</div>
@endsection
