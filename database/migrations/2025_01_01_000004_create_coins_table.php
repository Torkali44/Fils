<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('coins', function (Blueprint $t) {
            $t->id();
            $t->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('category_id')->constrained();
            $t->foreignId('sub_section_id')->constrained();       // sale / display / info
            $t->foreignId('country_id')->constrained();
            $t->foreignId('denomination_id')->nullable()->constrained();

            $t->string('title_ar');
            $t->string('slug')->unique();
            $t->longText('description')->nullable();

            // معلومات تفصيلية (كلها اختيارية ماعدا العنوان والأقسام)
            $t->string('issue')->nullable();          // الإصدار
            $t->string('ruler')->nullable();          // الرئيس / الحاكم
            $t->year('year_issued')->nullable();      // تاريخ الإنشاء
            $t->year('year_withdrawn')->nullable();   // تاريخ الاختفاء
            $t->decimal('face_value', 12, 2)->nullable();
            $t->string('currency_code', 8)->nullable();
            $t->string('serial_number')->nullable();
            $t->string('printer')->nullable();
            $t->string('material')->nullable();       // الخامة
            $t->string('grade')->nullable();          // الحالة
            $t->decimal('weight_g', 8, 2)->nullable();
            $t->string('dimensions')->nullable();

            // بيع
            $t->boolean('for_sale')->default(false);
            $t->decimal('price', 12, 2)->nullable();
            $t->integer('stock')->default(1);

            // فيديو
            $t->string('video_url')->nullable();

            // حالة الاعتماد
            $t->enum('status', ['draft','pending','published','rejected'])->default('pending');
            $t->text('reject_reason')->nullable();

            $t->unsignedBigInteger('views')->default(0);
            $t->timestamps();

            $t->index(['status','for_sale']);
            $t->index(['category_id','country_id','denomination_id']);
        });

        Schema::create('coin_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('coin_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->string('caption')->nullable();
            $t->integer('sort')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('coin_images');
        Schema::dropIfExists('coins');
    }
};
