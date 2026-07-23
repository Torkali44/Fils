@props(['coin'])
@php
    $cover = $coin->cover();
    $isMetal = in_array($coin->category->slug ?? '', ['coins','gold','silver','antique','antik']);
@endphp
<a href="{{ route('coin.show', $coin) }}" class="card overflow-hidden group block h-full flex flex-col">
    <div class="relative aspect-[4/3] bg-gradient-to-br from-fils-cream via-white to-fils-green/5 flex items-center justify-center overflow-hidden">
        @if($cover)
            <img
                src="{{ asset('storage/'.$cover) }}"
                alt="{{ $coin->title_ar }}"
                loading="lazy"
                class="w-full h-full {{ $isMetal ? 'object-cover' : 'object-contain p-3 md:p-4' }} group-hover:scale-[1.04] transition duration-500"
            >
        @else
            <div class="text-fils-green/25 text-5xl">🪙</div>
        @endif

        <div class="absolute inset-0 bg-gradient-to-t from-fils-ink/25 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>

        <div class="absolute top-2.5 right-2.5 flex flex-col gap-1.5">
            @if($coin->for_sale)
                <span class="chip !bg-fils-green !text-white shadow-md">للبيع</span>
            @else
                <span class="chip !bg-fils-gold !text-fils-green shadow-md">للعرض</span>
            @endif
            @if($coin->grade)
                <span class="chip !bg-white/95 backdrop-blur shadow-sm">{{ $coin->grade }}</span>
            @endif
        </div>

        @if($coin->country)
            <span class="absolute bottom-2.5 right-2.5 chip !bg-white/95 backdrop-blur shadow-sm">
                {{ $coin->country->flag ?? '' }} {{ $coin->country->name_ar }}
            </span>
        @endif
    </div>

    <div class="p-4 md:p-5 flex-1 flex flex-col">
        <h3 class="font-bold text-fils-ink line-clamp-2 leading-snug group-hover:text-fils-green transition">{{ $coin->title_ar }}</h3>
        <div class="mt-2 text-sm text-fils-ink/55">
            {{ $coin->denomination->name_ar ?? $coin->category->name_ar ?? '—' }}
            @if($coin->year_issued)
                <span class="text-fils-ink/35">·</span> {{ $coin->year_issued }}
            @endif
        </div>
        <div class="mt-auto pt-4 flex items-end justify-between gap-2 border-t border-fils-green/5 mt-4">
            @if($coin->for_sale && $coin->price)
                <div>
                    <div class="text-[11px] text-fils-ink/45 mb-0.5">السعر</div>
                    <div class="font-display text-lg md:text-xl text-fils-green font-bold leading-none">
                        {{ number_format($coin->price, 0) }}
                        <span class="text-xs font-sans font-semibold text-fils-ink/45">{{ $coin->currency_code ?? '' }}</span>
                    </div>
                </div>
            @else
                <div class="text-sm text-fils-gold font-semibold">عرض فقط</div>
            @endif
            <span class="text-fils-green/40 group-hover:text-fils-gold transition text-sm font-semibold">التفاصيل ←</span>
        </div>
    </div>
</a>
