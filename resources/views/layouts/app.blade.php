<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'فلس — سوق العملات القديمة')</title>
    <meta name="description" content="@yield('description','فلس: منصة بيع وعرض العملات القديمة، البانكنوت، الأنتيك والعملات الذهبية والفضية.')">
    <link rel="icon" type="image/png" href="{{ asset('images/fils-logo.png') }}">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    @include('partials.navbar')
    @include('partials.toast')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
