<?php $__env->startSection('title', $category->name_ar.' — '.$sub->name_ar); ?>
<?php $__env->startSection('content'); ?>
<section class="max-w-[95rem] mx-auto px-4 py-12">
    <?php echo $__env->make('partials.breadcrumb', ['items' => [
        'الأقسام' => route('catalog.sections'),
        $category->name_ar => route('catalog.subsections',$category),
        $sub->name_ar => null,
    ]], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <h1 class="section-title mb-8">اختر الدولة</h1>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php $__empty_1 = true; $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $co): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('catalog.denominations',[$category,$sub,$co])); ?>" class="card p-6 text-center hover:border-fils-gold hover:-translate-y-1">
                <div class="text-4xl mb-2"><?php echo e($co->flag ?? '🏳️'); ?></div>
                <div class="font-semibold text-fils-green"><?php echo e($co->name_ar); ?></div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full text-center text-fils-ink/50 py-20">
                <div class="text-5xl mb-3">🗺️</div>
                لا توجد دول تحتوي على قطع في هذا القسم بعد.
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/catalog/countries.blade.php ENDPATH**/ ?>