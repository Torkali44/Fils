<?php $__env->startSection('title', $country->name_ar.' — '.$category->name_ar); ?>
<?php $__env->startSection('content'); ?>
<section class="max-w-[95rem] mx-auto px-4 py-12">
    <?php echo $__env->make('partials.breadcrumb', ['items' => [
        'الأقسام' => route('catalog.sections'),
        $category->name_ar => route('catalog.subsections',$category),
        $sub->name_ar => route('catalog.countries',[$category,$sub]),
        $country->name_ar => null,
    ]], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="flex items-center gap-4 mb-8">
        <div class="text-4xl"><?php echo e($country->flag ?? '🏳️'); ?></div>
        <h1 class="section-title">فئات <?php echo e($country->name_ar); ?></h1>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php $__empty_1 = true; $__currentLoopData = $denominations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('catalog.coins',[$category,$sub,$country,$d])); ?>" class="card p-6 text-center hover:border-fils-gold hover:-translate-y-1">
                <div class="font-display text-2xl text-fils-green"><?php echo e($d->name_ar); ?></div>
                <div class="text-xs text-fils-ink/60 mt-1"><?php echo e($d->currency_code); ?></div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full text-center text-fils-ink/50 py-20">
                <div class="text-5xl mb-3">💵</div>
                لا توجد فئات مضافة لهذه الدولة بعد.
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/catalog/denominations.blade.php ENDPATH**/ ?>