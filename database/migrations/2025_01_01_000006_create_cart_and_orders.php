<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('coin_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('qty')->default(1);
            $t->timestamps();
            $t->unique(['user_id','coin_id']);
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('reference')->unique();
            $t->foreignId('user_id')->constrained();
            $t->decimal('subtotal', 12, 2)->default(0);
            $t->decimal('shipping', 12, 2)->default(0);
            $t->decimal('total',    12, 2)->default(0);
            $t->enum('status', ['pending','paid','shipped','delivered','cancelled'])->default('pending');
            $t->string('shipping_name')->nullable();
            $t->string('shipping_phone')->nullable();
            $t->text('shipping_address')->nullable();
            $t->string('country_code',5)->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('coin_id')->constrained();
            $t->foreignId('seller_id')->constrained('users');
            $t->string('title_snapshot');
            $t->decimal('price', 12, 2);
            $t->unsignedInteger('qty');
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('cart_items');
    }
};
