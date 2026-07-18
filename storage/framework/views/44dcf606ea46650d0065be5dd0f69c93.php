<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['coin']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['coin']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>
<a href="<?php echo e(route('coin.show', $coin)); ?>" class="card overflow-hidden group block">
    <div class="relative aspect-[4/3] bg-fils-cream flex items-center justify-center overflow-hidden">
        <?php if($coin->cover()): ?>
            <img src="<?php echo e(asset('storage/'.$coin->cover())); ?>" alt="<?php echo e($coin->title_ar); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        <?php else: ?>
            <div class="text-fils-green/25 text-5xl">🪙</div>
        <?php endif; ?>
        <div class="absolute top-2 right-2 flex flex-col gap-1">
            <?php if($coin->for_sale): ?>
                <span class="chip !bg-fils-green !text-white shadow">للبيع</span>
            <?php else: ?>
                <span class="chip !bg-fils-gold !text-fils-green shadow">للعرض</span>
            <?php endif; ?>
        </div>
        <?php if($coin->country): ?>
            <span class="absolute bottom-2 right-2 chip !bg-white/90 backdrop-blur"><?php echo e($coin->country->flag ?? ''); ?> <?php echo e($coin->country->name_ar); ?></span>
        <?php endif; ?>
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-fils-ink line-clamp-1 group-hover:text-fils-green transition"><?php echo e($coin->title_ar); ?></h3>
        <div class="mt-2 flex items-center justify-between">
            <span class="text-xs text-fils-ink/60"><?php echo e($coin->denomination->name_ar ?? $coin->category->name_ar ?? '—'); ?></span>
            <?php if($coin->for_sale && $coin->price): ?>
                <span class="font-display text-fils-green font-bold"><?php echo e(number_format($coin->price,2)); ?> <span class="text-xs text-fils-ink/50"><?php echo e($coin->currency_code ?? ''); ?></span></span>
            <?php else: ?>
                <span class="text-xs text-fils-gold font-semibold">عرض فقط</span>
            <?php endif; ?>
        </div>
    </div>
</a>
<?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/components/coin-card.blade.php ENDPATH**/ ?>