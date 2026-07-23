<?php $__env->startSection('title', $denomination->name_ar.' — '.$country->name_ar); ?>
<?php $__env->startSection('content'); ?>
<section class="max-w-[95rem] mx-auto px-4 py-12">
    <?php echo $__env->make('partials.breadcrumb', ['items' => [
        'الأقسام' => route('catalog.sections'),
        $category->name_ar => route('catalog.subsections',$category),
        $sub->name_ar => route('catalog.countries',[$category,$sub]),
        $country->name_ar => route('catalog.denominations',[$category,$sub,$country]),
        $denomination->name_ar => null,
    ]], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="flex items-end justify-between mb-6">
        <h1 class="section-title"><?php echo e($denomination->name_ar); ?> — <?php echo e($country->name_ar); ?></h1>
        <span class="text-sm text-fils-ink/60"><?php echo e($coins->total()); ?> قطعة</span>
    </div>

    
    <form method="GET" class="card p-4 mb-8 flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[180px]">
            <label class="label">بحث</label>
            <input name="q" value="<?php echo e(request('q')); ?>" class="input" placeholder="ابحث بالاسم...">
        </div>
        <div class="min-w-[130px]">
            <label class="label">النوع</label>
            <select name="for_sale" class="input">
                <option value="">الكل</option>
                <option value="1" <?php if(request('for_sale')==='1'): echo 'selected'; endif; ?>>للبيع</option>
                <option value="0" <?php if(request('for_sale')==='0'): echo 'selected'; endif; ?>>للعرض</option>
            </select>
        </div>
        <?php if($grades->count()): ?>
        <div class="min-w-[120px]">
            <label class="label">الدرجة</label>
            <select name="grade" class="input">
                <option value="">الكل</option>
                <?php $__currentLoopData = $grades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($g); ?>" <?php if(request('grade')==$g): echo 'selected'; endif; ?>><?php echo e($g); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <?php endif; ?>
        <div class="min-w-[150px]">
            <label class="label">الترتيب</label>
            <select name="sort" class="input">
                <?php $__currentLoopData = ['newest'=>'الأحدث','price_asc'=>'الأرخص','price_desc'=>'الأغلى','oldest'=>'الأقدم إصدارًا']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($v); ?>" <?php if(request('sort',$v)==$v): echo 'selected'; endif; ?>><?php echo e($l); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="flex gap-2">
            <button class="btn-primary">تطبيق</button>
            <a href="<?php echo e(url()->current()); ?>" class="btn-ghost">إعادة</a>
        </div>
    </form>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        <?php $__empty_1 = true; $__currentLoopData = $coins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full text-center py-20 text-fils-ink/50">
                <div class="text-5xl mb-3">🪙</div>
                لا توجد قطع مضافة بعد في هذه الفئة.
            </div>
        <?php endif; ?>
    </div>
    <div class="mt-8"><?php echo e($coins->links()); ?></div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/catalog/coins.blade.php ENDPATH**/ ?>