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
<?php
    $cover = $coin->cover();
    $isMetal = in_array($coin->category->slug ?? '', ['coins','gold','silver','antique','antik']);
?>
<a href="<?php echo e(route('coin.show', $coin)); ?>" class="card overflow-hidden group block h-full flex flex-col">
    <div class="relative aspect-[4/3] bg-gradient-to-br from-fils-cream via-white to-fils-green/5 flex items-center justify-center overflow-hidden">
        <?php if($cover): ?>
            <img
                src="<?php echo e(asset('storage/'.$cover)); ?>"
                alt="<?php echo e($coin->title_ar); ?>"
                loading="lazy"
                class="w-full h-full <?php echo e($isMetal ? 'object-cover' : 'object-contain p-3 md:p-4'); ?> group-hover:scale-[1.04] transition duration-500"
            >
        <?php else: ?>
            <div class="text-fils-green/25 text-5xl">🪙</div>
        <?php endif; ?>

        <div class="absolute inset-0 bg-gradient-to-t from-fils-ink/25 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>

        <div class="absolute top-2.5 right-2.5 flex flex-col gap-1.5">
            <?php if($coin->for_sale): ?>
                <span class="chip !bg-fils-green !text-white shadow-md">للبيع</span>
            <?php else: ?>
                <span class="chip !bg-fils-gold !text-fils-green shadow-md">للعرض</span>
            <?php endif; ?>
            <?php if($coin->grade): ?>
                <span class="chip !bg-white/95 backdrop-blur shadow-sm"><?php echo e($coin->grade); ?></span>
            <?php endif; ?>
        </div>

        <?php if($coin->country): ?>
            <span class="absolute bottom-2.5 right-2.5 chip !bg-white/95 backdrop-blur shadow-sm">
                <?php echo e($coin->country->flag ?? ''); ?> <?php echo e($coin->country->name_ar); ?>

            </span>
        <?php endif; ?>
    </div>

    <div class="p-4 md:p-5 flex-1 flex flex-col">
        <h3 class="font-bold text-fils-ink line-clamp-2 leading-snug group-hover:text-fils-green transition"><?php echo e($coin->title_ar); ?></h3>
        <div class="mt-2 text-sm text-fils-ink/55">
            <?php echo e($coin->denomination->name_ar ?? $coin->category->name_ar ?? '—'); ?>

            <?php if($coin->year_issued): ?>
                <span class="text-fils-ink/35">·</span> <?php echo e($coin->year_issued); ?>

            <?php endif; ?>
        </div>
        <div class="mt-auto pt-4 flex items-end justify-between gap-2 border-t border-fils-green/5 mt-4">
            <?php if($coin->for_sale && $coin->price): ?>
                <div>
                    <div class="text-[11px] text-fils-ink/45 mb-0.5">السعر</div>
                    <div class="font-display text-lg md:text-xl text-fils-green font-bold leading-none">
                        <?php echo e(number_format($coin->price, 0)); ?>

                        <span class="text-xs font-sans font-semibold text-fils-ink/45"><?php echo e($coin->currency_code ?? ''); ?></span>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-sm text-fils-gold font-semibold">عرض فقط</div>
            <?php endif; ?>
            <span class="text-fils-green/40 group-hover:text-fils-gold transition text-sm font-semibold">التفاصيل ←</span>
        </div>
    </div>
</a>
<?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/components/coin-card.blade.php ENDPATH**/ ?>