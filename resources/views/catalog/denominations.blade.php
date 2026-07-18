@extends('layouts.app')
@section('title', $country->name_ar.' — '.$category->name_ar)
@section('content')
<section class="max-w-[95rem] mx-auto px-4 py-12">
    @include('partials.breadcrumb', ['items' => [
        'الأقسام' => route('catalog.sections'),
        $category->name_ar => route('catalog.subsections',$category),
        $sub->name_ar => route('catalog.countries',[$category,$sub]),
        $country->name_ar => null,
    ]])
    <div class="flex items-center gap-4 mb-8">
        <div class="text-4xl">{{ $country->flag ?? '🏳️' }}</div>
        <h1 class="section-title">فئات {{ $country->name_ar }}</h1>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @forelse($denominations as $d)
            <a href="{{ route('catalog.coins',[$category,$sub,$country,$d]) }}" class="card p-6 text-center hover:border-fils-gold hover:-translate-y-1">
                <div class="font-display text-2xl text-fils-green">{{ $d->name_ar }}</div>
                <div class="text-xs text-fils-ink/60 mt-1">{{ $d->currency_code }}</div>
            </a>
        @empty
            <div class="col-span-full text-center text-fils-ink/50 py-20">
                <div class="text-5xl mb-3">💵</div>
                لا توجد فئات مضافة لهذه الدولة بعد.
            </div>
        @endforelse
    </div>
</section>
@endsection
