@extends('layouts.app')
@section('title','إنشاء حساب')
@section('content')
<section class="max-w-5xl mx-auto px-4 py-14">
    <div class="grid md:grid-cols-2 rounded-3xl overflow-hidden shadow-xl border border-fils-green/10 bg-white">
        {{-- Brand panel --}}
        <div class="hidden md:flex flex-col justify-center items-center gap-4 bg-gradient-to-br from-fils-green via-fils-green2 to-fils-ink text-white p-10 pattern-dots">
            <img src="{{ asset('images/fils-logo.png') }}" alt="فلس" class="w-28 h-28 rounded-full ring-2 ring-fils-gold/50 object-cover bg-white">
            <h2 class="font-display text-3xl text-fils-gold">انضم إلى فلس</h2>
            <p class="text-center text-white/80 text-sm max-w-xs">أنشئ حسابك لتصفّح واقتناء القطع، أو سجّل كبائع وأنشئ متجرك الخاص.</p>
        </div>

        {{-- Form --}}
        <div class="p-8 md:p-10" x-data="{ role: '{{ old('role','user') }}' }">
            <h1 class="font-display text-3xl text-fils-green mb-6">إنشاء حساب</h1>
            <form method="POST" action="{{ route('register') }}" class="space-y-4">@csrf
                <div>
                    <label class="label">الاسم الكامل</label>
                    <input name="name" value="{{ old('name') }}" class="input" required>
                </div>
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
                    <label class="label">نوع الحساب</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="user" x-model="role" class="peer sr-only">
                            <div class="rounded-xl border-2 border-fils-green/15 peer-checked:border-fils-gold peer-checked:bg-fils-gold/10 p-3 text-center transition">
                                <div class="text-2xl">🛍️</div>
                                <div class="font-semibold text-fils-green text-sm mt-1">مشترٍ / متصفّح</div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="seller" x-model="role" class="peer sr-only">
                            <div class="rounded-xl border-2 border-fils-green/15 peer-checked:border-fils-gold peer-checked:bg-fils-gold/10 p-3 text-center transition">
                                <div class="text-2xl">🏪</div>
                                <div class="font-semibold text-fils-green text-sm mt-1">بائع</div>
                            </div>
                        </label>
                    </div>
                </div>
                <div x-show="role==='seller'" x-cloak>
                    <label class="label">اسم المتجر</label>
                    <input name="shop_name" value="{{ old('shop_name') }}" class="input" placeholder="مثال: متجر النوادر">
                </div>
                <div class="flex gap-2">
                    <div class="flex-1">
                        <label class="label">كلمة السر</label>
                        <input type="password" name="password" class="input" required>
                    </div>
                    <div class="flex-1">
                        <label class="label">تأكيد كلمة السر</label>
                        <input type="password" name="password_confirmation" class="input" required>
                    </div>
                </div>
                <button class="btn-primary w-full">تسجيل</button>
                <p class="text-center text-sm text-fils-ink/70">لديك حساب؟ <a class="text-fils-gold font-semibold hover:underline" href="{{ route('login') }}">تسجيل الدخول</a></p>
            </form>
        </div>
    </div>
</section>
@endsection
