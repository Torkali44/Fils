@extends('layouts.app')
@section('title','السلة')
@section('content')
<section class="max-w-5xl mx-auto px-4 py-12">
    <h1 class="section-title mb-6">سلة الشراء</h1>
    @if($items->isEmpty())
        <div class="card p-10 text-center text-fils-ink/60">سلتك فارغة.</div>
    @else
        <div class="card overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-fils-green text-white"><tr>
                    <th class="p-3 text-right">القطعة</th><th>السعر</th><th>الكمية</th><th>الإجمالي</th><th></th>
                </tr></thead>
                <tbody>
                @foreach($items as $it)
                    <tr class="border-t">
                        <td class="p-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('storage/'.$it->coin->cover()) }}" class="w-14 h-14 rounded object-cover">
                                <a href="{{ route('coin.show',$it->coin) }}" class="font-semibold text-fils-green">{{ $it->coin->title_ar }}</a>
                            </div>
                        </td>
                        <td class="text-center">{{ number_format($it->coin->price,2) }}</td>
                        <td class="text-center">
                            <form method="POST" action="{{ route('cart.update',$it) }}">@csrf @method('PATCH')
                                <input name="qty" type="number" value="{{ $it->qty }}" min="1" class="input w-20 text-center">
                            </form>
                        </td>
                        <td class="text-center font-semibold">{{ number_format($it->lineTotal(),2) }}</td>
                        <td class="text-center">
                            <form method="POST" action="{{ route('cart.remove',$it) }}">@csrf @method('DELETE')
                                <button class="text-red-600">حذف</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('orders.checkout') }}" class="mt-8 grid md:grid-cols-2 gap-4">@csrf
            <div><label class="label">اسم المستلم</label><input name="shipping_name" class="input" required></div>
            <div class="flex gap-2">
                <div class="w-32"><label class="label">رمز الدولة</label>@include('partials.country-code', ['selected' => old('country_code', auth()->user()->country_code ?? '+20')])</div>
                <div class="flex-1"><label class="label">هاتف المستلم</label><input name="shipping_phone" value="{{ old('shipping_phone', auth()->user()->phone ?? '') }}" class="input" required></div>
            </div>
            <div class="md:col-span-2"><label class="label">العنوان</label><textarea name="shipping_address" class="input" required></textarea></div>
            <div class="md:col-span-2"><label class="label">ملاحظات</label><textarea name="notes" class="input"></textarea></div>
            <div class="md:col-span-2 flex justify-between items-center">
                <div class="font-display text-2xl text-fils-green">الإجمالي: {{ number_format($items->sum(fn($i)=>$i->lineTotal()),2) }}</div>
                <button class="btn-primary">تأكيد الطلب</button>
            </div>
        </form>
    @endif
</section>
@endsection
