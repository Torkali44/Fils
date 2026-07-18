<?php $__env->startSection('title', $sub ? (['sale'=>'الأقسام — للبيع','display'=>'الأقسام — للعرض','info'=>'الأقسام — معلومات'][$sub]) : 'الأقسام'); ?>
<?php $__env->startSection('content'); ?>
<section class="max-w-[95rem] mx-auto px-4 py-12">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <div class="text-fils-gold font-semibold tracking-wider text-sm">استكشف المجموعة</div>
        <h1 class="section-title mt-1">
            <?php switch($sub):
                case ('sale'): ?> الأقسام المتاحة للبيع <?php break; ?>
                <?php case ('display'): ?> الأقسام المتاحة للعرض <?php break; ?>
                <?php case ('info'): ?> الأقسام — معلومات وتفاصيل <?php break; ?>
                <?php default: ?> الأقسام الرئيسية
            <?php endswitch; ?>
        </h1>
        <p class="mt-2 text-fils-ink/60">اختر القسم ثم الدولة ثم الفئة للوصول إلى القطع.</p>
    </div>

    <?php if($sub): ?>
        <div class="flex justify-center gap-2 mb-8 text-sm">
            <a href="<?php echo e(route('catalog.sections')); ?>" class="chip <?php echo e(!$sub ? '!bg-fils-green !text-white' : ''); ?>">الكل</a>
            <a href="<?php echo e(route('catalog.sections',['sub'=>'sale'])); ?>" class="chip <?php echo e($sub=='sale' ? '!bg-fils-green !text-white' : ''); ?>">للبيع</a>
            <a href="<?php echo e(route('catalog.sections',['sub'=>'display'])); ?>" class="chip <?php echo e($sub=='display' ? '!bg-fils-green !text-white' : ''); ?>">للعرض</a>
            <a href="<?php echo e(route('catalog.sections',['sub'=>'info'])); ?>" class="chip <?php echo e($sub=='info' ? '!bg-fils-green !text-white' : ''); ?>">معلومات</a>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $target = $sub
                    ? route('catalog.countries', [$c, $sub])
                    : route('catalog.subsections', $c);
            ?>
            <a href="<?php echo e($target); ?>" class="card p-8 text-center hover:border-fils-gold hover:-translate-y-1 group">
                <div class="w-20 h-20 mx-auto rounded-full bg-fils-green/5 group-hover:bg-fils-gold/10 flex items-center justify-center text-5xl mb-4 transition"><?php echo e($c->icon ?? '🪙'); ?></div>
                <div class="font-display text-2xl text-fils-green"><?php echo e($c->name_ar); ?></div>
                <?php if(!$sub): ?><div class="mt-1 text-xs text-fils-ink/50">بيع · عرض · معلومات</div><?php endif; ?>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/catalog/sections.blade.php ENDPATH**/ ?>