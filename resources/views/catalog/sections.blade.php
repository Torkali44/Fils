@extends('layouts.app')
@section('title', $sub ? (['sale'=>'الأقسام — للبيع','display'=>'الأقسام — للعرض','info'=>'الأقسام — معلومات'][$sub]) : 'الأقسام')
@section('content')
<section class="max-w-[95rem] mx-auto px-4 py-12">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <div class="text-fils-gold font-semibold tracking-wider text-sm">استكشف المجموعة</div>
        <h1 class="section-title mt-1">
            @switch($sub)
                @case('sale') الأقسام المتاحة للبيع @break
                @case('display') الأقسام المتاحة للعرض @break
                @case('info') الأقسام — معلومات وتفاصيل @break
                @default الأقسام الرئيسية
            @endswitch
        </h1>
        <p class="mt-2 text-fils-ink/60">اختر القسم ثم الدولة ثم الفئة للوصول إلى القطع.</p>
    </div>

    @if($sub)
        <div class="flex justify-center gap-2 mb-8 text-sm">
            <a href="{{ route('catalog.sections') }}" class="chip {{ !$sub ? '!bg-fils-green !text-white' : '' }}">الكل</a>
            <a href="{{ route('catalog.sections',['sub'=>'sale']) }}" class="chip {{ $sub=='sale' ? '!bg-fils-green !text-white' : '' }}">للبيع</a>
            <a href="{{ route('catalog.sections',['sub'=>'display']) }}" class="chip {{ $sub=='display' ? '!bg-fils-green !text-white' : '' }}">للعرض</a>
            <a href="{{ route('catalog.sections',['sub'=>'info']) }}" class="chip {{ $sub=='info' ? '!bg-fils-green !text-white' : '' }}">معلومات</a>
        </div>
    @endif

    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($categories as $c)
            @php
                $target = $sub
                    ? route('catalog.countries', [$c, $sub])
                    : route('catalog.subsections', $c);
            @endphp
            <a href="{{ $target }}" class="card p-8 text-center hover:border-fils-gold hover:-translate-y-1 group">
                <div class="w-20 h-20 mx-auto rounded-full bg-fils-green/5 group-hover:bg-fils-gold/10 flex items-center justify-center text-5xl mb-4 transition">{{ $c->icon ?? '🪙' }}</div>
                <div class="font-display text-2xl text-fils-green">{{ $c->name_ar }}</div>
                @if(!$sub)<div class="mt-1 text-xs text-fils-ink/50">بيع · عرض · معلومات</div>@endif
            </a>
        @endforeach
    </div>
</section>
@endsection
