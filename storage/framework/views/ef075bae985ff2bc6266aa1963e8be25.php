<header x-data="{ open:false }" class="sticky top-0 z-40 bg-fils-green/95 backdrop-blur text-white shadow-lg border-b border-fils-gold/20">
    <div class="max-w-[95rem] mx-auto flex items-center justify-between gap-4 px-4 md:px-6 py-4 md:py-5">
        <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 shrink-0">
            <img src="<?php echo e(asset('images/fils-logo.png')); ?>" alt="فلس" class="w-16 h-16 md:w-20 md:h-20 rounded-full ring-2 ring-fils-gold/60 object-cover bg-white">
            <div class="hidden sm:block leading-tight">
                <div class="font-display text-2xl md:text-3xl text-fils-gold">فلس</div>
                <div class="text-[10px] tracking-[0.28em] text-white/60 uppercase">Coins · Notes · Antiques</div>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-8 text-base font-semibold">
            <a class="hover:text-fils-gold transition" href="<?php echo e(route('home')); ?>">الرئيسية</a>
            <a class="hover:text-fils-gold transition" href="<?php echo e(route('catalog.sections')); ?>">الأقسام</a>
            <a class="hover:text-fils-gold transition" href="<?php echo e(route('catalog.sections', ['sub'=>'sale'])); ?>">للبيع</a>
            <a class="hover:text-fils-gold transition" href="<?php echo e(route('catalog.sections', ['sub'=>'display'])); ?>">للعرض</a>
            <a class="hover:text-fils-gold transition" href="<?php echo e(route('catalog.sections', ['sub'=>'info'])); ?>">معلومات</a>
        </nav>

        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('search')); ?>" class="w-11 h-11 rounded-full bg-white/10 hover:bg-fils-gold hover:text-fils-green flex items-center justify-center transition" title="بحث">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.35-5.4a6.75 6.75 0 11-13.5 0 6.75 6.75 0 0113.5 0z"/></svg>
            </a>
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('cart.index')); ?>" class="relative w-11 h-11 rounded-full bg-white/10 hover:bg-fils-gold hover:text-fils-green flex items-center justify-center transition" title="السلة">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.5l.4 2m0 0l1.5 8.25h9.9l1.5-6.75H5.4M6 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/></svg>
                </a>
                <?php if(auth()->user()->isAdmin()): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="hidden sm:inline-flex chip">لوحة الأدمن</a>
                <?php elseif(auth()->user()->isSeller()): ?>
                    <a href="<?php echo e(route('seller.dashboard')); ?>" class="hidden sm:inline-flex chip">لوحة البائع</a>
                <?php endif; ?>
                <a href="<?php echo e(route('orders.index')); ?>" class="hidden sm:inline text-base hover:text-fils-gold">طلباتي</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                    <button class="text-base hover:text-fils-gold">خروج</button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="text-base hover:text-fils-gold">دخول</a>
                <a href="<?php echo e(route('register')); ?>" class="btn-gold !py-2 !px-5">إنشاء حساب</a>
            <?php endif; ?>
            <button @click="open=!open" class="md:hidden w-11 h-11 rounded-full bg-white/10 flex items-center justify-center" aria-label="القائمة">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak class="md:hidden border-t border-white/10 bg-fils-green">
        <nav class="max-w-[95rem] mx-auto px-4 py-3 flex flex-col gap-3 text-sm font-semibold">
            <a class="hover:text-fils-gold" href="<?php echo e(route('home')); ?>">الرئيسية</a>
            <a class="hover:text-fils-gold" href="<?php echo e(route('catalog.sections')); ?>">الأقسام</a>
            <a class="hover:text-fils-gold" href="<?php echo e(route('catalog.sections', ['sub'=>'sale'])); ?>">للبيع</a>
            <a class="hover:text-fils-gold" href="<?php echo e(route('catalog.sections', ['sub'=>'display'])); ?>">للعرض</a>
            <a class="hover:text-fils-gold" href="<?php echo e(route('catalog.sections', ['sub'=>'info'])); ?>">معلومات</a>
            <?php if(auth()->guard()->check()): ?><a class="hover:text-fils-gold" href="<?php echo e(route('orders.index')); ?>">طلباتي</a><?php endif; ?>
        </nav>
    </div>
</header>
<?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/partials/navbar.blade.php ENDPATH**/ ?>