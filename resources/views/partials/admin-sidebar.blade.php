<aside class="w-64 bg-fils-green text-white min-h-screen p-4 hidden md:block">
    <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 mb-6">
        <img src="{{ asset('images/fils-logo.png') }}" alt="فلس" class="w-16 h-16 rounded-full ring-2 ring-fils-gold/60 object-cover bg-white">
        <div class="font-display text-lg text-fils-gold">لوحة الأدمن</div>
    </a>
    @php $links = [
        'admin.dashboard' => ['📊','لوحة القيادة'],
        'admin.banners.index' => ['🖼️','البانرات'],
        'admin.categories.index' => ['🗂️','الأقسام'],
        'admin.subsections.index' => ['📁','الأقسام الفرعية'],
        'admin.countries.index' => ['🏳️','الدول'],
        'admin.denominations.index' => ['💵','الفئات'],
        'admin.coins.index' => ['🪙','العملات'],
        'admin.users.index' => ['👥','المستخدمين'],
        'admin.orders.index' => ['🧾','الطلبات'],
    ]; @endphp
    <nav class="space-y-1">
        @foreach($links as $route => [$icon, $label])
            <a href="{{ route($route) }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-fils-green2 {{ request()->routeIs($route) ? 'bg-fils-green2 text-fils-gold' : '' }}">
                <span>{{ $icon }}</span><span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>
</aside>
