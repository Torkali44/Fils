<?php $__env->startSection('title', $category->name_ar); ?>
<?php $__env->startSection('content'); ?>
<section class="max-w-[95rem] mx-auto px-4 py-12">
    <?php echo $__env->make('partials.breadcrumb', ['items' => [
        'الأقسام' => route('catalog.sections'),
        $category->name_ar => null,
    ]], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="flex items-center gap-4 mb-8">
        <div class="w-16 h-16 rounded-full bg-fils-green/5 flex items-center justify-center text-4xl"><?php echo e($category->icon ?? '🪙'); ?></div>
        <div>
            <h1 class="section-title"><?php echo e($category->name_ar); ?></h1>
            <p class="text-fils-ink/60 text-sm mt-1">اختر نوع القسم للمتابعة</p>
        </div>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
        <?php $__currentLoopData = $subs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('catalog.countries',[$category,$s])); ?>" class="card p-8 text-center hover:border-fils-gold hover:-translate-y-1">
                <div class="text-4xl mb-3"><?php echo e(['sale'=>'🛒','display'=>'🖼️','info'=>'📖'][$s->type] ?? '📁'); ?></div>
                <div class="font-display text-2xl text-fils-green"><?php echo e($s->name_ar); ?></div>
                <div class="mt-2 text-sm text-fils-ink/60"><?php echo e(['sale'=>'شراء وبيع','display'=>'عرض فقط','info'=>'معلومات وتفاصيل'][$s->type] ?? ''); ?></div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/catalog/subsections.blade.php ENDPATH**/ ?>