<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'فلس — سوق العملات القديمة'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description','فلس: منصة بيع وعرض العملات القديمة، البانكنوت، الأنتيك والعملات الذهبية والفضية.'); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/fils-logo.png')); ?>">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css','resources/js/app.js']); ?>
</head>
<body class="min-h-screen flex flex-col">
    <?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('partials.toast', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="flex-1">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>