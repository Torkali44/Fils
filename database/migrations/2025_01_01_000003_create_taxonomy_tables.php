<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $t) {   // ورقية / معدنية / أنتيك / فضية / ذهبية
            $t->id();
            $t->string('name_ar');
            $t->string('name_en')->nullable();
            $t->string('slug')->unique();
            $t->string('icon')->nullable();
            $t->string('cover')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('sub_sections', function (Blueprint $t) { // بيع / عرض / معلومات
            $t->id();
            $t->string('name_ar');
            $t->string('slug');
            $t->string('type');                                  // sale | display | info
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->unique(['category_id','slug']);
        });
        Schema::create('countries', function (Blueprint $t) {
            $t->id();
            $t->string('name_ar');
            $t->string('name_en')->nullable();
            $t->string('slug')->unique();
            $t->string('iso2', 2)->nullable();
            $t->string('flag')->nullable();
            $t->timestamps();
        });
        Schema::create('denominations', function (Blueprint $t) { // 5 جنيه، 100 جنيه ...
            $t->id();
            $t->foreignId('country_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name_ar');
            $t->string('slug');
            $t->decimal('face_value', 12, 2)->nullable();
            $t->string('currency_code', 8)->nullable();
            $t->timestamps();
            $t->unique(['country_id','category_id','slug']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('denominations');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('sub_sections');
        Schema::dropIfExists('categories');
    }
};
