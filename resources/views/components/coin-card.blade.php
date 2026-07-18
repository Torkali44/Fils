@props(['coin'])
<a href="{{ route('coin.show', $coin) }}" class="card overflow-hidden group block">
    <div class="relative aspect-[4/3] bg-fils-cream flex items-center justify-center overflow-hidden">
        @if($coin->cover())
            <img src="{{ asset('storage/'.$coin->cover()) }}" alt="{{ $coin->title_ar }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        @else
            <div class="text-fils-green/25 text-5xl">🪙</div>
        @endif
        <div class="absolute top-2 right-2 flex flex-col gap-1">
            @if($coin->for_sale)
                <span class="chip !bg-fils-green !text-white shadow">للبيع</span>
            @else
                <span class="chip !bg-fils-gold !text-fils-green shadow">للعرض</span>
            @endif
        </div>
        @if($coin->country)
            <span class="absolute bottom-2 right-2 chip !bg-white/90 backdrop-blur">{{ $coin->country->flag ?? '' }} {{ $coin->country->name_ar }}</span>
        @endif
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-fils-ink line-clamp-1 group-hover:text-fils-green transition">{{ $coin->title_ar }}</h3>
        <div class="mt-2 flex items-center justify-between">
            <span class="text-xs text-fils-ink/60">{{ $coin->denomination->name_ar ?? $coin->category->name_ar ?? '—' }}</span>
            @if($coin->for_sale && $coin->price)
                <span class="font-display text-fils-green font-bold">{{ number_format($coin->price,2) }} <span class="text-xs text-fils-ink/50">{{ $coin->currency_code ?? '' }}</span></span>
            @else
                <span class="text-xs text-fils-gold font-semibold">عرض فقط</span>
            @endif
        </div>
    </div>
</a>
