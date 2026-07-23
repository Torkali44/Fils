<?php $__env->startSection('title', $coin->title_ar); ?>
<?php $__env->startSection('content'); ?>
<?php
    $images = $coin->images->map(fn($i)=>asset('storage/'.$i->path))->values();
    if ($images->isEmpty() && $coin->cover()) $images = collect([asset('storage/'.$coin->cover())]);
?>
<section class="max-w-[95rem] mx-auto px-4 py-10" x-data="{ main: '<?php echo e($images->first() ?? ''); ?>' }">
    <?php echo $__env->make('partials.breadcrumb', ['items' => [
        'الأقسام' => route('catalog.sections'),
        $coin->category->name_ar => route('catalog.subsections',$coin->category),
        $coin->country->name_ar => null,
        $coin->title_ar => null,
    ]], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="grid md:grid-cols-2 gap-8 md:gap-10">
        
        <div>
            <div class="card overflow-hidden aspect-[4/3] flex items-center justify-center bg-gradient-to-br from-fils-cream via-white to-fils-green/5 shadow-lg">
                <?php if($images->isNotEmpty()): ?>
                    <img :src="main" class="w-full h-full object-contain p-3 md:p-5 transition duration-300" alt="<?php echo e($coin->title_ar); ?>">
                <?php else: ?>
                    <div class="text-fils-green/25 text-7xl">🪙</div>
                <?php endif; ?>
            </div>
            <?php if($images->count() > 1): ?>
                <div class="mt-3 grid grid-cols-4 sm:grid-cols-5 gap-2.5">
                    <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" @click="main='<?php echo e($img); ?>'" :class="main==='<?php echo e($img); ?>' ? 'ring-2 ring-fils-gold scale-[1.02]' : 'opacity-80 hover:opacity-100'" class="card overflow-hidden aspect-square transition">
                            <img src="<?php echo e($img); ?>" class="w-full h-full object-cover" alt="">
                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
            <?php if($coin->video_url): ?>
                <div class="mt-4 card overflow-hidden aspect-video">
                    <iframe src="<?php echo e($coin->video_url); ?>" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            <?php endif; ?>
        </div>

        
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <?php if($coin->for_sale): ?>
                    <span class="chip !bg-fils-green !text-white">للبيع</span>
                <?php else: ?>
                    <span class="chip !bg-fils-gold !text-fils-green">للعرض فقط</span>
                <?php endif; ?>
                <span class="chip"><?php echo e($coin->category->name_ar); ?></span>
                <span class="chip"><?php echo e($coin->country->flag ?? ''); ?> <?php echo e($coin->country->name_ar); ?></span>
                <?php if($coin->denomination): ?><span class="chip"><?php echo e($coin->denomination->name_ar); ?></span><?php endif; ?>
            </div>

            <h1 class="font-display text-3xl md:text-4xl text-fils-green"><?php echo e($coin->title_ar); ?></h1>

            <div class="mt-3 flex items-center gap-2 text-sm text-fils-ink/70">
                <span class="w-8 h-8 rounded-full bg-fils-green/10 flex items-center justify-center">🏪</span>
                البائع: <span class="font-semibold text-fils-green"><?php echo e($coin->seller->shop_name ?? $coin->seller->name); ?></span>
                <span class="text-fils-ink/40">·</span>
                <span>👁️ <?php echo e(number_format($coin->views)); ?> مشاهدة</span>
            </div>

            <?php if($coin->for_sale && $coin->price): ?>
                <div class="mt-5 card p-5">
                    <div class="flex items-end gap-2">
                        <div class="font-display text-4xl text-fils-green"><?php echo e(number_format($coin->price,2)); ?></div>
                        <div class="text-fils-ink/60 mb-1"><?php echo e($coin->currency_code); ?></div>
                    </div>
                    <div class="text-xs mt-1 <?php echo e($coin->stock > 0 ? 'text-fils-green' : 'text-red-600'); ?>">
                        <?php echo e($coin->stock > 0 ? 'متوفر · الكمية: '.$coin->stock : 'غير متوفر حاليًا'); ?>

                    </div>
                    <?php if(auth()->guard()->check()): ?>
                        <?php if($coin->stock > 0): ?>
                            <form method="POST" action="<?php echo e(route('cart.add',$coin)); ?>" class="mt-4 flex gap-3"><?php echo csrf_field(); ?>
                                <input type="number" name="qty" value="1" min="1" max="<?php echo e($coin->stock); ?>" class="input w-24">
                                <button class="btn-primary flex-1">أضف للسلة</button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="btn-primary w-full mt-4">سجّل الدخول للشراء</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="mt-5 card p-4 bg-fils-gold/5 text-sm text-fils-ink/70">
                    هذه القطعة معروضة لأغراض الأرشفة والاطلاع وغير متاحة للبيع.
                </div>
            <?php endif; ?>

            <div class="mt-6 grid grid-cols-2 gap-3 text-sm">
                <?php $__currentLoopData = [
                    'الإصدار' => $coin->issue,
                    'الرئيس/الحاكم' => $coin->ruler,
                    'سنة الإصدار' => $coin->year_issued,
                    'سنة الاختفاء' => $coin->year_withdrawn,
                    'القيمة الاسمية' => $coin->face_value,
                    'الرقم التسلسلي' => $coin->serial_number,
                    'الطابعة/دار السك' => $coin->printer,
                    'الخامة' => $coin->material,
                    'الحالة' => $coin->grade,
                    'الوزن (جم)' => $coin->weight_g,
                    'المقاسات' => $coin->dimensions,
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($value): ?>
                        <div class="card p-3 flex items-center justify-between">
                            <span class="text-fils-ink/60"><?php echo e($label); ?></span>
                            <span class="font-semibold text-fils-green"><?php echo e($value); ?></span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <?php if($coin->description): ?>
                <div class="mt-6">
                    <h3 class="font-semibold text-fils-green mb-2">الوصف</h3>
                    <div class="card p-5 leading-8 text-fils-ink/80"><?php echo nl2br(e($coin->description)); ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/coin/show.blade.php ENDPATH**/ ?>