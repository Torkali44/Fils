@extends('layouts.app')
@section('title','تسجيل الدخول')
@section('content')
<section class="max-w-5xl mx-auto px-4 py-14">
    <div class="grid md:grid-cols-2 rounded-3xl overflow-hidden shadow-xl border border-fils-green/10 bg-white">
        {{-- Brand panel --}}
        <div class="hidden md:flex flex-col justify-center items-center gap-4 bg-gradient-to-br from-fils-green via-fils-green2 to-fils-ink text-white p-10 pattern-dots">
            <img src="{{ asset('images/fils-logo.png') }}" alt="فلس" class="w-28 h-28 rounded-full ring-2 ring-fils-gold/50 object-cover bg-white">
            <h2 class="font-display text-3xl text-fils-gold">مرحبًا بعودتك</h2>
            <p class="text-center text-white/80 text-sm max-w-xs">سجّل الدخول لمتابعة مقتنياتك، طلباتك، ومتجرك على فلس.</p>
        </div>

        {{-- Form --}}
        <div class="p-8 md:p-10">
            <h1 class="font-display text-3xl text-fils-green mb-6">تسجيل الدخول</h1>
            <form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
                <div class="flex gap-2">
                    <div class="w-32">
                        <label class="label">رمز الدولة</label>
                        @include('partials.country-code', ['selected' => old('country_code','+20')])
                    </div>
                    <div class="flex-1">
                        <label class="label">رقم الهاتف</label>
                        <input name="phone" value="{{ old('phone') }}" class="input" inputmode="numeric" placeholder="10xxxxxxxx" required>
                    </div>
                </div>
                <div>
                    <label class="label">كلمة السر</label>
                    <input type="password" name="password" class="input" required>
                </div>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="rounded border-fils-green/30 text-fils-green"> تذكرني</label>
                <button class="btn-primary w-full">دخول</button>
                <p class="text-center text-sm text-fils-ink/70">ليس لديك حساب؟ <a class="text-fils-gold font-semibold hover:underline" href="{{ route('register') }}">إنشاء حساب</a></p>
            </form>
        </div>
    </div>
</section>
@endsection
