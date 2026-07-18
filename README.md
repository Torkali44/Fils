# Fils — موقع بيع وعرض العملات القديمة (Laravel 11 + Blade + Tailwind)

## المتطلبات
- PHP >= 8.2
- Composer
- MySQL 8 أو MariaDB
- Node.js 18+ (للـ Tailwind)

## التركيب
```bash
composer install
cp .env.example .env
php artisan key:generate
# عدّل بيانات قاعدة البيانات في .env
php artisan migrate --seed
php artisan storage:link
npm install && npm run build
php artisan serve
```

بيانات دخول الأدمن الافتراضية بعد seed:
- الهاتف: `+201000000000`  كلمة السر: `password`

## استركتشر المشروع

```
fils/
├── app/
│   ├── Models/                # User, Category, SubSection, Country, Denomination,
│   │                          # Coin, CoinImage, Order, OrderItem, CartItem, Banner, Role
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/          # تسجيل ودخول برقم الهاتف + OTP
│   │   │   ├── Admin/         # لوحة الأدمن (كل شيء)
│   │   │   ├── Seller/        # لوحة البائع (منتجاته فقط)
│   │   │   └── User/          # مستخدم عادي (تصفح، سلة، طلبات)
│   │   ├── Middleware/        # RoleMiddleware
│   │   └── Requests/          # FormRequests للتحقق
├── database/
│   ├── migrations/            # كل الجداول
│   └── seeders/               # أدمن + أقسام أساسية
├── resources/views/
│   ├── layouts/app.blade.php  # الليايوت الرئيسي (Header/Footer/RTL)
│   ├── components/            # navbar, footer, banner-slider, coin-card, ...
│   ├── home/index.blade.php   # الصفحة الرئيسية + السلايدر
│   ├── auth/                  # login, register, otp
│   ├── admin/                 # dashboard, banners, users, coins, orders
│   ├── seller/                # dashboard, coins (CRUD)
│   ├── catalog/               # sections → subsections → countries → denominations
│   ├── coin/show.blade.php    # صفحة العملة بكل التفاصيل
│   ├── cart/                  # السلة
│   └── orders/                # الطلبات
└── routes/web.php             # كل المسارات
```

## الفلسفة المعمارية

**الأدوار (Roles):** `admin`, `seller`, `user` — في جدول `roles` + `role_user`.
Middleware اسمه `role:admin` أو `role:seller` يحمي المسارات.

**الأقسام (Categories):** 5 أقسام رئيسية ثابتة (يقدر الأدمن يضيف/يعدّل):
- عملات ورقية / عملات معدنية / أنتيك / مصبوغات فضية / عملات ذهبية

**الأقسام الفرعية (SubSections):** `sale`, `display`, `info` — كل عملة تنتمي لواحدة.

**التسلسل الهرمي للتصفح:**
```
Category (ورقية) → SubSection (بيع) → Country (مصر) → Denomination (5 جنيه) → Coins
```

**العملة (Coin):** كل الحقول الاختيارية ما عدا: name, category, country, denomination, seller.
حقول: الإصدار، الرئيس/الحاكم، تاريخ الإنشاء، تاريخ الاختفاء، القيمة، الرقم التسلسلي،
الطابعة، المقاسات، الحالة (grade)، السعر (لو للبيع)، الوصف، فيديو (رابط)، صور متعددة.

**البانرات:** جدول `banners` (صورة أو رابط فيديو + رابط مقصود + ترتيب + مفعّل).
سلايدر في الصفحة الرئيسية يتحرك كل 3 ثواني (Swiper JS).

**السلة والطلبات:** `cart_items` (user_id, coin_id, qty) و `orders` + `order_items`.

**التسجيل بالهاتف:** رقم الهاتف + رمز الدولة (Country Code) + كلمة سر.
جاهز لإضافة OTP لاحقاً (تكامل Twilio/Vonage).

## الهوية البصرية

- **الأخضر الأساسي:** `#0E3A2A` (زي اللوجو)
- **الدهبي:** `#C9A44C`
- **الأبيض/الكريمي:** `#F7F5EE`
- الخط: Cairo (عربي) + Playfair Display (اللاتيني للأرقام والعناوين)
- الاتجاه: RTL افتراضياً.

