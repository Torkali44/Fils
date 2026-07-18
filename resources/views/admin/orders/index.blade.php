@extends('layouts.admin') @section('title','الطلبات')
@section('content')
@php
    $statusMap = ['pending'=>['بانتظار','bg-amber-100 text-amber-700'],'paid'=>['مدفوع','bg-green-100 text-green-700'],'shipped'=>['تم الشحن','bg-blue-100 text-blue-700'],'delivered'=>['تم التسليم','bg-emerald-100 text-emerald-700'],'cancelled'=>['ملغي','bg-red-100 text-red-700']];
@endphp
@include('admin.partials.filter', ['placeholder' => 'ابحث بالمرجع أو اسم العميل...', 'selects' => [
    ['name'=>'status', 'label'=>'الحالة', 'options'=>['pending'=>'بانتظار','paid'=>'مدفوع','shipped'=>'تم الشحن','delivered'=>'تم التسليم','cancelled'=>'ملغي']],
]])
<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-fils-green text-white">
            <tr>
                <th class="p-3 text-right">المرجع</th>
                <th>العميل</th>
                <th>الإجمالي</th>
                <th>الحالة</th>
                <th>التاريخ</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($items as $it)
            <tr class="border-t text-center">
                <td class="p-3 text-right font-mono">{{ $it->reference }}</td>
                <td>{{ $it->user->name ?? '—' }}</td>
                <td class="font-semibold text-fils-green">{{ number_format($it->total,2) }}</td>
                <td>
                    @php([$lbl,$cls] = $statusMap[$it->status] ?? [$it->status,'bg-gray-100'])
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $cls }}">{{ $lbl }}</span>
                </td>
                <td class="text-xs">{{ $it->created_at?->format('Y-m-d') }}</td>
                <td class="py-2"><a href="{{ route('admin.orders.show',$it) }}" class="text-fils-gold font-semibold">إدارة</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-8 text-center text-fils-ink/50">لا توجد طلبات.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
