@extends('layouts.app')
@section('title', $category->name_ar)
@section('content')
<section class="max-w-[95rem] mx-auto px-4 py-12">
    @include('partials.breadcrumb', ['items' => [
        'الأقسام' => route('catalog.sections'),
        $category->name_ar => null,
    ]])
    <div class="flex items-center gap-4 mb-8">
        <div class="w-16 h-16 rounded-full bg-fils-green/5 flex items-center justify-center text-4xl">{{ $category->icon ?? '🪙' }}</div>
        <div>
            <h1 class="section-title">{{ $category->name_ar }}</h1>
            <p class="text-fils-ink/60 text-sm mt-1">اختر نوع القسم للمتابعة</p>
        </div>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
        @foreach($subs as $s)
            <a href="{{ route('catalog.countries',[$category,$s]) }}" class="card p-8 text-center hover:border-fils-gold hover:-translate-y-1">
                <div class="text-4xl mb-3">{{ ['sale'=>'🛒','display'=>'🖼️','info'=>'📖'][$s->type] ?? '📁' }}</div>
                <div class="font-display text-2xl text-fils-green">{{ $s->name_ar }}</div>
                <div class="mt-2 text-sm text-fils-ink/60">{{ ['sale'=>'شراء وبيع','display'=>'عرض فقط','info'=>'معلومات وتفاصيل'][$s->type] ?? '' }}</div>
            </a>
        @endforeach
    </div>
</section>
@endsection
