<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('banners', function (Blueprint $t) {
            $t->id();
            $t->string('title')->nullable();
            $t->string('subtitle')->nullable();
            $t->enum('media_type', ['image','video'])->default('image');
            $t->string('media_url');                  // مسار صورة أو رابط فيديو
            $t->string('link_url')->nullable();       // يوجّه لو المستخدم ضغط
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamp('starts_at')->nullable();
            $t->timestamp('ends_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('banners'); }
};
