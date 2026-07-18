@extends('layouts.app')
@section('title','طلباتي')
@section('content')
<section class="max-w-5xl mx-auto px-4 py-12">
    <h1 class="section-title mb-6">طلباتي</h1>
    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-fils-green text-white"><tr><th class="p-3">المرجع</th><th>الإجمالي</th><th>الحالة</th><th>التاريخ</th><th></th></tr></thead>
            <tbody>
            @forelse($orders as $o)
                <tr class="border-t text-center">
                    <td class="p-3 font-mono">{{ $o->reference }}</td>
                    <td>{{ number_format($o->total,2) }}</td>
                    <td><span class="chip">{{ $o->status }}</span></td>
                    <td>{{ $o->created_at->format('Y-m-d') }}</td>
                    <td><a href="{{ route('orders.show',$o) }}" class="text-fils-gold font-semibold">عرض</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-10 text-center text-fils-ink/60">لا توجد طلبات.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
