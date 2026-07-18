@extends('layouts.app')
@section('title', $category->name_ar.' — '.$sub->name_ar)
@section('content')
<section class="max-w-[95rem] mx-auto px-4 py-12">
    @include('partials.breadcrumb', ['items' => [
        'الأقسام' => route('catalog.sections'),
        $category->name_ar => route('catalog.subsections',$category),
        $sub->name_ar => null,
    ]])
    <h1 class="section-title mb-8">اختر الدولة</h1>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @forelse($countries as $co)
            <a href="{{ route('catalog.denominations',[$category,$sub,$co]) }}" class="card p-6 text-center hover:border-fils-gold hover:-translate-y-1">
                <div class="text-4xl mb-2">{{ $co->flag ?? '🏳️' }}</div>
                <div class="font-semibold text-fils-green">{{ $co->name_ar }}</div>
            </a>
        @empty
            <div class="col-span-full text-center text-fils-ink/50 py-20">
                <div class="text-5xl mb-3">🗺️</div>
                لا توجد دول تحتوي على قطع في هذا القسم بعد.
            </div>
        @endforelse
    </div>
</section>
@endsection
