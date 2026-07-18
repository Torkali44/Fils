<?php $__env->startSection('title','نتائج البحث — فلس'); ?>

<?php $__env->startSection('content'); ?>
<section class="max-w-[95rem] mx-auto px-4 py-10">
    <h1 class="section-title mb-6">نتائج البحث <?php if($q): ?>عن: <span class="text-fils-gold"><?php echo e($q); ?></span><?php endif; ?></h1>

    <form method="GET" action="<?php echo e(route('search')); ?>" class="card p-4 mb-8 flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[220px]">
            <label class="label">بحث</label>
            <input name="q" value="<?php echo e($q); ?>" class="input" placeholder="ابحث باسم القطعة أو الرقم التسلسلي...">
        </div>
        <div class="min-w-[140px]">
            <label class="label">النوع</label>
            <select name="for_sale" class="input">
                <option value="">الكل</option>
                <option value="1" <?php if(request('for_sale')==='1'): echo 'selected'; endif; ?>>للبيع</option>
                <option value="0" <?php if(request('for_sale')==='0'): echo 'selected'; endif; ?>>للعرض</option>
            </select>
        </div>
        <button class="btn-primary">بحث</button>
    </form>

    <?php if($coins->count()): ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            <?php $__currentLoopData = $coins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
        <div class="mt-8"><?php echo e($coins->links()); ?></div>
    <?php else: ?>
        <div class="card p-12 text-center text-fils-ink/60">
            <div class="text-5xl mb-3">🔎</div>
            لا توجد نتائج مطابقة. جرّب كلمة أخرى أو تصفّح <a href="<?php echo e(route('catalog.sections')); ?>" class="text-fils-green font-semibold link-underline">الأقسام</a>.
        </div>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/home/search.blade.php ENDPATH**/ ?>