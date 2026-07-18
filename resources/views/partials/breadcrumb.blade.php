@php($items = $items ?? [])
<nav class="flex flex-wrap items-center gap-2 text-sm text-fils-ink/60 mb-6">
    @foreach($items as $label => $url)
        @if(!$loop->last && $url)
            <a href="{{ $url }}" class="hover:text-fils-gold transition">{{ $label }}</a>
            <span class="text-fils-gold/50">/</span>
        @else
            <span class="text-fils-green font-semibold">{{ $label }}</span>
        @endif
    @endforeach
</nav>
