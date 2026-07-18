@extends('layouts.app')
@section('title', $denomination->name_ar.' — '.$country->name_ar)
@section('content')
<section class="max-w-[95rem] mx-auto px-4 py-12">
    @include('partials.breadcrumb', ['items' => [
        'الأقسام' => route('catalog.sections'),
        $category->name_ar => route('catalog.subsections',$category),
        $sub->name_ar => route('catalog.countries',[$category,$sub]),
        $country->name_ar => route('catalog.denominations',[$category,$sub,$country]),
        $denomination->name_ar => null,
    ]])
    <div class="flex items-end justify-between mb-6">
        <h1 class="section-title">{{ $denomination->name_ar }} — {{ $country->name_ar }}</h1>
        <span class="text-sm text-fils-ink/60">{{ $coins->total() }} قطعة</span>
    </div>

    {{-- Filters --}}
    <form method="GET" class="card p-4 mb-8 flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[180px]">
            <label class="label">بحث</label>
            <input name="q" value="{{ request('q') }}" class="input" placeholder="ابحث بالاسم...">
        </div>
        <div class="min-w-[130px]">
            <label class="label">النوع</label>
            <select name="for_sale" class="input">
                <option value="">الكل</option>
                <option value="1" @selected(request('for_sale')==='1')>للبيع</option>
                <option value="0" @selected(request('for_sale')==='0')>للعرض</option>
            </select>
        </div>
        @if($grades->count())
        <div class="min-w-[120px]">
            <label class="label">الدرجة</label>
            <select name="grade" class="input">
                <option value="">الكل</option>
                @foreach($grades as $g)<option value="{{ $g }}" @selected(request('grade')==$g)>{{ $g }}</option>@endforeach
            </select>
        </div>
        @endif
        <div class="min-w-[150px]">
            <label class="label">الترتيب</label>
            <select name="sort" class="input">
                @foreach(['newest'=>'الأحدث','price_asc'=>'الأرخص','price_desc'=>'الأغلى','oldest'=>'الأقدم إصدارًا'] as $v=>$l)
                    <option value="{{ $v }}" @selected(request('sort',$v)==$v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button class="btn-primary">تطبيق</button>
            <a href="{{ url()->current() }}" class="btn-ghost">إعادة</a>
        </div>
    </form>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        @forelse($coins as $coin)
            <x-coin-card :coin="$coin" />
        @empty
            <div class="col-span-full text-center py-20 text-fils-ink/50">
                <div class="text-5xl mb-3">🪙</div>
                لا توجد قطع مضافة بعد في هذه الفئة.
            </div>
        @endforelse
    </div>
    <div class="mt-8">{{ $coins->links() }}</div>
</section>
@endsection
