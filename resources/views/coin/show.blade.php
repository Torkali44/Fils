@extends('layouts.app')
@section('title', $coin->title_ar)
@section('content')
@php
    $images = $coin->images->map(fn($i)=>asset('storage/'.$i->path))->values();
    if ($images->isEmpty() && $coin->cover()) $images = collect([asset('storage/'.$coin->cover())]);
@endphp
<section class="max-w-[95rem] mx-auto px-4 py-10" x-data="{ main: '{{ $images->first() ?? '' }}' }">
    @include('partials.breadcrumb', ['items' => [
        'الأقسام' => route('catalog.sections'),
        $coin->category->name_ar => route('catalog.subsections',$coin->category),
        $coin->country->name_ar => null,
        $coin->title_ar => null,
    ]])

    <div class="grid md:grid-cols-2 gap-8 md:gap-10">
        {{-- Gallery --}}
        <div>
            <div class="card overflow-hidden aspect-[4/3] flex items-center justify-center bg-gradient-to-br from-fils-cream via-white to-fils-green/5 shadow-lg">
                @if($images->isNotEmpty())
                    <img :src="main" class="w-full h-full object-contain p-3 md:p-5 transition duration-300" alt="{{ $coin->title_ar }}">
                @else
                    <div class="text-fils-green/25 text-7xl">🪙</div>
                @endif
            </div>
            @if($images->count() > 1)
                <div class="mt-3 grid grid-cols-4 sm:grid-cols-5 gap-2.5">
                    @foreach($images as $img)
                        <button type="button" @click="main='{{ $img }}'" :class="main==='{{ $img }}' ? 'ring-2 ring-fils-gold scale-[1.02]' : 'opacity-80 hover:opacity-100'" class="card overflow-hidden aspect-square transition">
                            <img src="{{ $img }}" class="w-full h-full object-cover" alt="">
                        </button>
                    @endforeach
                </div>
            @endif
            @if($coin->video_url)
                <div class="mt-4 card overflow-hidden aspect-video">
                    <iframe src="{{ $coin->video_url }}" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            @endif
        </div>

        {{-- Info --}}
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-3">
                @if($coin->for_sale)
                    <span class="chip !bg-fils-green !text-white">للبيع</span>
                @else
                    <span class="chip !bg-fils-gold !text-fils-green">للعرض فقط</span>
                @endif
                <span class="chip">{{ $coin->category->name_ar }}</span>
                <span class="chip">{{ $coin->country->flag ?? '' }} {{ $coin->country->name_ar }}</span>
                @if($coin->denomination)<span class="chip">{{ $coin->denomination->name_ar }}</span>@endif
            </div>

            <h1 class="font-display text-3xl md:text-4xl text-fils-green">{{ $coin->title_ar }}</h1>

            <div class="mt-3 flex items-center gap-2 text-sm text-fils-ink/70">
                <span class="w-8 h-8 rounded-full bg-fils-green/10 flex items-center justify-center">🏪</span>
                البائع: <span class="font-semibold text-fils-green">{{ $coin->seller->shop_name ?? $coin->seller->name }}</span>
                <span class="text-fils-ink/40">·</span>
                <span>👁️ {{ number_format($coin->views) }} مشاهدة</span>
            </div>

            @if($coin->for_sale && $coin->price)
                <div class="mt-5 card p-5">
                    <div class="flex items-end gap-2">
                        <div class="font-display text-4xl text-fils-green">{{ number_format($coin->price,2) }}</div>
                        <div class="text-fils-ink/60 mb-1">{{ $coin->currency_code }}</div>
                    </div>
                    <div class="text-xs mt-1 {{ $coin->stock > 0 ? 'text-fils-green' : 'text-red-600' }}">
                        {{ $coin->stock > 0 ? 'متوفر · الكمية: '.$coin->stock : 'غير متوفر حاليًا' }}
                    </div>
                    @auth
                        @if($coin->stock > 0)
                            <form method="POST" action="{{ route('cart.add',$coin) }}" class="mt-4 flex gap-3">@csrf
                                <input type="number" name="qty" value="1" min="1" max="{{ $coin->stock }}" class="input w-24">
                                <button class="btn-primary flex-1">أضف للسلة</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-primary w-full mt-4">سجّل الدخول للشراء</a>
                    @endauth
                </div>
            @else
                <div class="mt-5 card p-4 bg-fils-gold/5 text-sm text-fils-ink/70">
                    هذه القطعة معروضة لأغراض الأرشفة والاطلاع وغير متاحة للبيع.
                </div>
            @endif

            <div class="mt-6 grid grid-cols-2 gap-3 text-sm">
                @foreach([
                    'الإصدار' => $coin->issue,
                    'الرئيس/الحاكم' => $coin->ruler,
                    'سنة الإصدار' => $coin->year_issued,
                    'سنة الاختفاء' => $coin->year_withdrawn,
                    'القيمة الاسمية' => $coin->face_value,
                    'الرقم التسلسلي' => $coin->serial_number,
                    'الطابعة/دار السك' => $coin->printer,
                    'الخامة' => $coin->material,
                    'الحالة' => $coin->grade,
                    'الوزن (جم)' => $coin->weight_g,
                    'المقاسات' => $coin->dimensions,
                ] as $label => $value)
                    @if($value)
                        <div class="card p-3 flex items-center justify-between">
                            <span class="text-fils-ink/60">{{ $label }}</span>
                            <span class="font-semibold text-fils-green">{{ $value }}</span>
                        </div>
                    @endif
                @endforeach
            </div>

            @if($coin->description)
                <div class="mt-6">
                    <h3 class="font-semibold text-fils-green mb-2">الوصف</h3>
                    <div class="card p-5 leading-8 text-fils-ink/80">{!! nl2br(e($coin->description)) !!}</div>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
