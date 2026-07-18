
<div class="fixed top-5 inset-x-0 z-[60] flex flex-col items-center gap-3 px-4 pointer-events-none">
    <?php if(session('success')): ?>
        <div x-data="{ show:false }" x-init="$nextTick(()=>show=true); setTimeout(()=>show=false, 4500)"
             x-show="show" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="pointer-events-auto relative w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl border border-fils-green/10 flex items-center gap-3 p-4">
            <div class="w-10 h-10 rounded-full bg-fils-green/10 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-fils-green" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            </div>
            <div class="flex-1">
                <div class="font-semibold text-fils-green">تم بنجاح</div>
                <div class="text-sm text-fils-ink/70"><?php echo e(session('success')); ?></div>
            </div>
            <button @click="show=false" class="text-fils-ink/40 hover:text-fils-ink transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="absolute bottom-0 inset-x-0 h-1 bg-fils-gold origin-right" x-init="$el.animate([{transform:'scaleX(1)'},{transform:'scaleX(0)'}],{duration:4500,easing:'linear'})"></div>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div x-data="{ show:false }" x-init="$nextTick(()=>show=true); setTimeout(()=>show=false, 6000)"
             x-show="show" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="pointer-events-auto relative w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl border border-red-200 flex items-start gap-3 p-4">
            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008M12 3l9 16.5H3L12 3z"/></svg>
            </div>
            <div class="flex-1">
                <div class="font-semibold text-red-700">يرجى المراجعة</div>
                <ul class="text-sm text-red-600/90 list-disc pr-4 mt-1 space-y-0.5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <button @click="show=false" class="text-red-400 hover:text-red-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/partials/toast.blade.php ENDPATH**/ ?>