<footer class="mt-20 bg-fils-green text-white/80">
    <div class="max-w-[95rem] mx-auto grid md:grid-cols-4 gap-8 px-4 py-12">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <img src="<?php echo e(asset('images/fils-logo.png')); ?>" alt="فلس" class="w-14 h-14 rounded-full ring-2 ring-fils-gold/50 object-cover bg-white">
                <div class="font-display text-2xl text-fils-gold">فلس</div>
            </div>
            <p class="text-sm leading-7">سوق متخصص في اقتناء وعرض العملات القديمة، البانكنوت، الأنتيك، والقطع النادرة من مختلف دول العالم.</p>
        </div>
        <div>
            <div class="text-fils-gold font-semibold mb-3">استكشاف</div>
            <ul class="space-y-2 text-sm">
                <li><a href="<?php echo e(route('catalog.sections')); ?>" class="hover:text-fils-gold transition">جميع الأقسام</a></li>
                <li><a href="<?php echo e(route('catalog.sections', ['sub'=>'sale'])); ?>" class="hover:text-fils-gold transition">متاح للبيع</a></li>
                <li><a href="<?php echo e(route('catalog.sections', ['sub'=>'display'])); ?>" class="hover:text-fils-gold transition">معرض القطع</a></li>
                <li><a href="<?php echo e(route('home')); ?>" class="hover:text-fils-gold transition">الأحدث</a></li>
            </ul>
        </div>
        <div>
            <div class="text-fils-gold font-semibold mb-3">حسابك</div>
            <ul class="space-y-2 text-sm">
                <li><a href="<?php echo e(route('login')); ?>" class="hover:text-fils-gold transition">تسجيل الدخول</a></li>
                <li><a href="<?php echo e(route('register')); ?>" class="hover:text-fils-gold transition">إنشاء حساب</a></li>
                <li><a href="<?php echo e(route('register')); ?>" class="hover:text-fils-gold transition">انضم كبائع</a></li>
            </ul>
        </div>
        <div>
            <div class="text-fils-gold font-semibold mb-3">تواصل معنا</div>
            <p class="text-sm">support@fils.example</p>
            <div class="flex gap-3 mt-4">
                <span class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-fils-gold hover:text-fils-green transition cursor-pointer">f</span>
                <span class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-fils-gold hover:text-fils-green transition cursor-pointer">t</span>
                <span class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-fils-gold hover:text-fils-green transition cursor-pointer">in</span>
            </div>
        </div>
    </div>
    <div class="border-t border-white/10 py-4 text-center text-xs">© <?php echo e(date('Y')); ?> فلس — جميع الحقوق محفوظة</div>
</footer>
<?php /**PATH C:\Users\SAMA\Downloads\fils-laravel\resources\views/partials/footer.blade.php ENDPATH**/ ?>