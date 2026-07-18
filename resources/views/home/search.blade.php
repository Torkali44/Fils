@extends('layouts.app')
@section('title','نتائج البحث — فلس')

@section('content')
<section class="max-w-[95rem] mx-auto px-4 py-10">
    <h1 class="section-title mb-6">نتائج البحث @if($q)عن: <span class="text-fils-gold">{{ $q }}</span>@endif</h1>

    <form method="GET" action="{{ route('search') }}" class="card p-4 mb-8 flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[220px]">
            <label class="label">بحث</label>
            <input name="q" value="{{ $q }}" class="input" placeholder="ابحث باسم القطعة أو الرقم التسلسلي...">
        </div>
        <div class="min-w-[140px]">
            <label class="label">النوع</label>
            <select name="for_sale" class="input">
                <option value="">الكل</option>
                <option value="1" @selected(request('for_sale')==='1')>للبيع</option>
                <option value="0" @selected(request('for_sale')==='0')>للعرض</option>
            </select>
        </div>
        <button class="btn-primary">بحث</button>
    </form>

    @if($coins->count())
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($coins as $coin)
                <x-coin-card :coin="$coin" />
            @endforeach
        </div>
        <div class="mt-8">{{ $coins->links() }}</div>
    @else
        <div class="card p-12 text-center text-fils-ink/60">
            <div class="text-5xl mb-3">🔎</div>
            لا توجد نتائج مطابقة. جرّب كلمة أخرى أو تصفّح <a href="{{ route('catalog.sections') }}" class="text-fils-green font-semibold link-underline">الأقسام</a>.
        </div>
    @endif
</section>
@endsection
