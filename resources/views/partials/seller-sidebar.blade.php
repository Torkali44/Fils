<aside class="w-64 bg-fils-green text-white min-h-screen p-4 hidden md:block">
    <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 mb-6">
        <img src="{{ asset('images/fils-logo.png') }}" alt="فلس" class="w-16 h-16 rounded-full ring-2 ring-fils-gold/60 object-cover bg-white">
        <div class="font-display text-lg text-fils-gold">لوحة البائع</div>
    </a>
    @php $links = [
        'seller.dashboard' => ['📊','لوحة القيادة'],
        'seller.coins.index' => ['🪙','منتجاتي'],
        'seller.orders.index' => ['🧾','طلبات مبيعاتي'],
    ]; @endphp
    <nav class="space-y-1">
    @foreach($links as $r => [$i,$l])
        <a href="{{ route($r) }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-fils-green2 {{ request()->routeIs($r) ? 'bg-fils-green2 text-fils-gold' : '' }}"><span>{{ $i }}</span><span>{{ $l }}</span></a>
    @endforeach
    </nav>
</aside>
