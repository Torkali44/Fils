<?php $__env->startSection('title','فلس — سوق العملات والبانكنوت والأنتيك'); ?>

<?php $__env->startSection('content'); ?>


<section class="relative overflow-hidden bg-fils-green text-white">
    <div class="absolute inset-0 pattern-dots opacity-40"></div>
    <div class="absolute -top-40 -right-40 w-[520px] h-[520px] bg-fils-gold/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-40 -left-40 w-[520px] h-[520px] bg-fils-green2/40 rounded-full blur-3xl"></div>

    <div class="relative max-w-[95rem] mx-auto px-6 md:px-12 pt-14 md:pt-20 pb-24 md:pb-28 grid md:grid-cols-2 gap-10 md:gap-12 items-center">
        
        <div class="order-2 md:order-1 text-center md:text-right">
            <div class="inline-flex items-center gap-2 chip !bg-white/10 !text-fils-gold ring-1 ring-fils-gold/30 mb-6">
                <span class="w-1.5 h-1.5 rounded-full bg-fils-gold"></span> منصة متكاملة لعالم العملات والنوادر
            </div>
            <h1 class="font-display text-3xl sm:text-4xl md:text-6xl leading-[1.2]">
                اكتشف واقتنِ <span class="text-fils-gold">العملات النادرة</span> بثقة ووضوح
            </h1>
            <p class="mt-5 md:mt-6 text-base sm:text-lg md:text-xl text-white/80 max-w-xl mx-auto md:mx-0 leading-relaxed">
                سوق للعملات القديمة والأوراق النقدية والمقتنيات الأثرية من مختلف دول العالم — للبيع أو للعرض، بمعلومات دقيقة وبائعين موثوقين.
            </p>
            <div class="mt-8 flex flex-wrap gap-3 justify-center md:justify-start">
                <a href="<?php echo e(route('catalog.sections', ['sub'=>'sale'])); ?>" class="btn-gold text-lg">
                    ابدأ التصفّح الآن
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                </a>
                <a href="<?php echo e(route('catalog.sections')); ?>" class="btn-ghost !text-white !border-white/30 hover:!bg-white/10 text-lg">استكشف الأقسام</a>
            </div>

            
            <div class="mt-10 grid grid-cols-2 sm:grid-cols-4 gap-5 max-w-2xl mx-auto md:mx-0">
                <?php $__currentLoopData = [
                    ['🪙', number_format($stats['coins']).'+', 'قطعة معروضة'],
                    ['🌍', number_format($stats['countries']).'+', 'دولة'],
                    ['👥', number_format($stats['members']).'+', 'عضو مسجّل'],
                    ['📚', $stats['categories'], 'أقسام رئيسية'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$i,$n,$l]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center gap-3 justify-center md:justify-start">
                        <div class="w-11 h-11 rounded-xl bg-fils-gold/15 text-fils-gold flex items-center justify-center text-xl shrink-0"><?php echo e($i); ?></div>
                        <div class="text-right">
                            <div class="font-display text-2xl text-fils-gold font-bold leading-none"><?php echo e($n); ?></div>
                            <div class="text-xs text-white/60 mt-1"><?php echo e($l); ?></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="order-1 md:order-2 flex justify-center">
            <div class="relative w-64 h-64 sm:w-80 sm:h-80 md:w-[26rem] md:h-[26rem]">
                <div class="absolute inset-0 rounded-full bg-fils-gold/10 blur-2xl"></div>
                <div class="absolute inset-0 rounded-full border border-fils-gold/25"></div>
                <div class="absolute inset-8 rounded-full border border-fils-gold/15"></div>
                <div class="absolute inset-16 rounded-full border border-dashed border-fils-gold/25"></div>

                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-44 h-44 md:w-60 md:h-60 rounded-full bg-fils-green2/70 ring-2 ring-fils-gold/40 flex items-center justify-center shadow-2xl">
                        <img src="<?php echo e(asset('images/fils-logo.png')); ?>" alt="فلس" class="w-36 h-36 md:w-48 md:h-48 rounded-full object-cover bg-white">
                    </div>
                </div>

                <?php $__currentLoopData = [['top-0 left-1/2 -translate-x-1/2','🪙'],['bottom-0 left-1/2 -translate-x-1/2','📜'],['top-1/2 right-0 -translate-y-1/2','🏅'],['top-1/2 left-0 -translate-y-1/2','🏺']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$pos,$ic]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="absolute <?php echo e($pos); ?> w-14 h-14 md:w-16 md:h-16 rounded-2xl bg-fils-green2 ring-1 ring-fils-gold/30 flex items-center justify-center text-2xl md:text-3xl shadow-lg"><?php echo e($ic); ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>


<div class="relative max-w-[80rem] mx-auto px-4 -mt-8 md:-mt-9 z-30">
    <form method="GET" action="<?php echo e(route('search')); ?>" class="card flex items-center gap-2 p-2 shadow-2xl">
        <a href="<?php echo e(route('catalog.sections')); ?>" class="btn-ghost !py-3 shrink-0 gap-2 hidden sm:inline-flex">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M6 12h12M9.75 17.25h4.5"/></svg>
            تصفية
        </a>
        <input name="q" class="flex-1 min-w-0 border-0 focus:ring-0 bg-transparent text-base md:text-lg text-fils-ink placeholder:text-fils-ink/40" placeholder="ابحث عن قطعة، رقم تسلسلي، أو فئة...">
        <button class="btn-primary !px-5 md:!px-6 shrink-0" aria-label="بحث">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.35-5.4a6.75 6.75 0 11-13.5 0 6.75 6.75 0 0113.5 0z"/></svg>
            <span class="hidden md:inline">بحث</span>
        </button>
    </form>
</div>


<?php if($banners->count()): ?>
<section class="max-w-[95rem] mx-auto px-4 pt-16 md:pt-20 pb-4">
    <div class="text-center mb-6">
        <h2 class="section-title inline-flex items-center gap-2"><span class="text-fils-gold">★</span> نختار لك</h2>
    </div>

    <div class="relative">
        <div class="swiper hero-swiper rounded-3xl overflow-hidden shadow-2xl border border-fils-green/10 bg-white">
            <div class="swiper-wrapper">
                <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="swiper-slide">
                        <div class="flex flex-col">
                            <?php if($b->media_type === 'video'): ?>
                                <video src="<?php echo e(Str::startsWith($b->media_url,'http') ? $b->media_url : asset('storage/'.$b->media_url)); ?>" autoplay muted loop playsinline class="w-full h-[240px] sm:h-[360px] md:h-[520px] object-contain bg-fils-ink/5"></video>
                            <?php else: ?>
                                <img src="<?php echo e(Str::startsWith($b->media_url,'http') ? $b->media_url : asset('storage/'.$b->media_url)); ?>" alt="<?php echo e($b->title); ?>" class="w-full h-[240px] sm:h-[360px] md:h-[520px] object-contain bg-fils-ink/5">
                            <?php endif; ?>
                            <?php if($b->title || $b->subtitle || $b->link_url): ?>
                                <div class="bg-gradient-to-l from-fils-green to-fils-green2 text-white px-5 md:px-10 py-5 md:py-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div class="min-w-0">
                                        <?php if($b->title): ?><h3 class="font-display text-2xl sm:text-3xl md:text-5xl text-fils-gold leading-tight break-words"><?php echo e($b->title); ?></h3><?php endif; ?>
                                        <?php if($b->subtitle): ?><p class="mt-2 text-sm sm:text-base md:text-xl text-white/90 leading-relaxed"><?php echo e($b->subtitle); ?></p><?php endif; ?>
                                    </div>
                                    <?php if($b->link_url): ?>
                                        <a href="<?php echo e($b->link_url); ?>" target="_blank" rel="noopener" class="btn-gold shrink-0 md:text-lg">
                                            للاطلاع
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php if($banners->count() > 1): ?>
                <div class="hero-pagination absolute bottom-3 inset-x-0 flex justify-center gap-2 z-10"></div>
            <?php endif; ?>
        </div>

        <?php if($banners->count() > 1): ?>
            <button class="hero-prev absolute top-[110px] sm:top-[170px] md:top-[240px] right-3 md:right-5 z-20 w-11 h-11 md:w-14 md:h-14 rounded-full bg-white/90 hover:bg-fils-gold hover:text-white text-fils-green shadow-xl flex items-center justify-center transition" aria-label="السابق">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            </button>
            <button class="hero-next absolute top-[110px] sm:top-[170px] md:top-[240px] left-3 md:left-5 z-20 w-11 h-11 md:w-14 md:h-14 rounded-full bg-white/90 hover:bg-fils-gold hover:text-white text-fils-green shadow-xl flex items-center justify-center transition" aria-label="التالي">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5l-7.5-7.5 7.5-7.5"/></svg>
            </button>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>


<section class="max-w-[95rem] mx-auto px-4 py-16">
    <div class="text-center mb-10">
        <div class="text-fils-gold font-semibold tracking-wider">تصفّح حسب النوع</div>
        <h2 class="section-title mt-1">الأقسام الرئيسية</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5">
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('catalog.subsections', $c)); ?>" class="card p-6 text-center hover:border-fils-gold hover:-translate-y-1 flex flex-col items-center">
                <div class="w-16 h-16 rounded-2xl bg-fils-green/5 flex items-center justify-center text-4xl mb-4"><?php echo e($c->icon ?? '🪙'); ?></div>
                <div class="font-bold text-fils-green"><?php echo e($c->name_ar); ?></div>
                <div class="text-sm text-fils-ink/50 mt-1"><?php echo e($c->coins_count); ?> قطعة</div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('catalog.sections')); ?>" class="rounded-2xl border-2 border-dashed border-fils-green/20 p-6 text-center hover:border-fils-gold hover:bg-fils-green/5 transition flex flex-col items-center justify-center">
            <div class="w-16 h-16 rounded-2xl bg-fils-gold/10 flex items-center justify-center text-3xl text-fils-gold mb-4">+</div>
            <div class="font-bold text-fils-green">المزيد</div>
            <div class="text-sm text-fils-ink/50 mt-1">استكشف الكل</div>
        </a>
    </div>
</section>


<section class="bg-white border-y border-fils-green/10">
    <div class="max-w-[95rem] mx-auto px-4 py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php $__currentLoopData = [
            ['🛡️','بائعون موثوقون','قطع مراجعة ومعتمدة من الإدارة'],
            ['🔎','معلومات دقيقة','تفاصيل الإصدار والحاكم والقيمة والرقم التسلسلي'],
            ['🤝','بيع وعرض','اقتنِ ما تحب أو اعرض مقتنياتك للأرشفة'],
            ['🌍','دول متعددة','عملات وأوراق نقدية من كل أنحاء العالم'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$i,$t,$d]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-2xl bg-fils-cream/60 border border-fils-green/10 p-6 hover:shadow-lg transition">
                <div class="w-12 h-12 rounded-xl bg-fils-green/10 flex items-center justify-center text-2xl mb-4"><?php echo e($i); ?></div>
                <div class="font-bold text-lg text-fils-green"><?php echo e($t); ?></div>
                <div class="text-sm text-fils-ink/60 mt-1 leading-relaxed"><?php echo e($d); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<?php if($featured->count()): ?>
<section class="max-w-[95rem] mx-auto px-4 py-16">
    <div class="text-center mb-10">
        <div class="text-fils-gold font-semibold tracking-wider">مختارات حديثة</div>
        <h2 class="section-title mt-1">قطع مميزة</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        <?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if (isset($component)) { $__componentOriginalaa8ea55bdc84b65b9fa8febfedecf290 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaa8ea55bdc84b65b9fa8febfedecf290 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.coin-card','data' => ['coin' => $coin]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('coin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['coin' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($coin)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalaa8ea55bdc84b65b9fa8febfedecf290)): ?>
<?php $attributes = $__attributesOriginalaa8ea55bdc84b65b9fa8febfedecf290; ?>
<?php unset($__attributesOriginalaa8ea55bdc84b65b9fa8febfedecf290); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalaa8ea55bdc84b65b9fa8febfedecf290)): ?>
<?php $component = $__componentOriginalaa8ea55bdc84b65b9fa8febfedecf290; ?>
<?php unset($__componentOriginalaa8ea55bdc84b65b9fa8febfedecf290); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="text-center mt-10">
        <a href="<?php echo e(route('catalog.sections')); ?>" class="btn-ghost">عرض الكل</a>
    </div>
</section>
<?php endif; ?>


<?php if($forSale->count()): ?>
<section class="max-w-[95rem] mx-auto px-4 py-16">
    <div class="text-center mb-10">
        <div class="text-fils-gold font-semibold tracking-wider">فرص اقتناء</div>
        <h2 class="section-title mt-1">متاح للبيع الآن</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        <?php $__currentLoopData = $forSale; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if (isset($component)) { $__componentOriginalaa8ea55bdc84b65b9fa8febfedecf290 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaa8ea55bdc84b65b9fa8febfedecf290 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.coin-card','data' => ['coin' => $coin]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('coin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['coin' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($coin)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalaa8ea55bdc84b65b9fa8febfedecf290)): ?>
<?php $attributes = $__attributesOriginalaa8ea55bdc84b65b9fa8febfedecf290; ?>
<?php unset($__attributesOriginalaa8ea55bdc84b65b9fa8febfedecf290); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalaa8ea55bdc84b65b9fa8febfedecf290)): ?>
<?php $component = $__componentOriginalaa8ea55bdc84b65b9fa8febfedecf290; ?>
<?php unset($__componentOriginalaa8ea55bdc84b65b9fa8febfedecf290); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="text-center mt-10">
        <a href="<?php echo e(route('catalog.sections', ['sub'=>'sale'])); ?>" class="btn-ghost">كل المعروض للبيع</a>
    </div>
</section>
<?php endif; ?>


<section class="max-w-[95rem] mx-auto px-4 pb-20">
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-l from-fils-green to-fils-ink text-white p-10 md:p-14 shadow-gold">
        <div class="absolute inset-0 pattern-dots opacity-30"></div>
        <div class="absolute -top-20 -left-20 w-72 h-72 bg-fils-gold/10 rounded-full blur-3xl"></div>
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-center md:text-right">
                <h3 class="font-display text-3xl md:text-4xl text-fils-gold">لديك قطع نادرة؟ ابدأ البيع اليوم</h3>
                <p class="mt-3 text-white/85 text-lg max-w-2xl">انضم كبائع وأنشئ متجرك الخاص لعرض وبيع مقتنياتك لآلاف الهواة حول العالم.</p>
            </div>
            <a href="<?php echo e(route('register')); ?>" class="btn-gold whitespace-nowrap text-lg">انضم كبائع الآن</a>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/home/index.blade.php ENDPATH**/ ?>