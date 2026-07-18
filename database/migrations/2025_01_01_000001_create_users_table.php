<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('country_code', 5);                 // +20, +966, ...
            $t->string('phone', 20);
            $t->string('email')->nullable()->unique();
            $t->timestamp('phone_verified_at')->nullable();
            $t->string('password');
            $t->string('avatar')->nullable();
            $t->string('shop_name')->nullable();           // للبائعين
            $t->text('bio')->nullable();
            $t->boolean('is_active')->default(true);
            $t->rememberToken();
            $t->timestamps();
            $t->unique(['country_code','phone']);
        });
        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('phone')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });
        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });
    }
    public function down(): void {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
