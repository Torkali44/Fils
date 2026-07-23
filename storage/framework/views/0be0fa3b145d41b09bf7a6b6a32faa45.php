<?php ($items = $items ?? []); ?>
<nav class="flex flex-wrap items-center gap-2 text-sm text-fils-ink/60 mb-6">
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(!$loop->last && $url): ?>
            <a href="<?php echo e($url); ?>" class="hover:text-fils-gold transition"><?php echo e($label); ?></a>
            <span class="text-fils-gold/50">/</span>
        <?php else: ?>
            <span class="text-fils-green font-semibold"><?php echo e($label); ?></span>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</nav>
<?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/partials/breadcrumb.blade.php ENDPATH**/ ?>