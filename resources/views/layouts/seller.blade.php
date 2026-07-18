<!DOCTYPE html><html lang="ar" dir="rtl"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','لوحة البائع') · فلس</title>
<link rel="icon" type="image/png" href="{{ asset('images/fils-logo.png') }}">
@vite(['resources/css/app.css','resources/js/app.js'])
</head><body class="bg-fils-cream">
<div class="flex min-h-screen">
    @include('partials.seller-sidebar')
    <div class="flex-1">
        <header class="bg-white border-b border-fils-green/10 px-6 py-3 flex items-center justify-between">
            <div class="font-display text-xl text-fils-green">@yield('title')</div>
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('home') }}" class="text-fils-green">← الموقع</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button>خروج</button></form>
            </div>
        </header>
        @include('partials.toast')
        <main class="p-6">
            @yield('content')
        </main>
    </div>
</div>
</body></html>
