<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('buyer');
            $t->boolean('is_active')->default(true);
        });

        Schema::create('stores', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->string('status')->default('pending'); // pending|approved|rejected
            $t->string('reject_reason')->nullable();
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('store_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->unsignedBigInteger('price');
            $t->unsignedInteger('stock')->default(0);
            $t->string('image')->nullable();
            $t->string('status')->default('pending'); // pending|active|rejected|inactive
            $t->boolean('featured')->default(false);
            $t->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('qty');
            $t->unique(['user_id', 'product_id']);
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->string('number')->unique();
            $t->string('recipient');
            $t->string('phone');
            $t->text('address');
            $t->string('shipping_method');
            $t->string('payment_method');
            $t->string('payment_status')->default('unpaid'); // unpaid|paid|cod
            $t->unsignedBigInteger('subtotal');
            $t->unsignedBigInteger('shipping');
            $t->unsignedBigInteger('total');
            $t->timestamps();
        });

        Schema::create('sub_orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('store_id')->constrained();
            $t->unsignedBigInteger('subtotal')->default(0);
            $t->unsignedBigInteger('shipping')->default(0);
            $t->unsignedBigInteger('commission')->default(0);
            $t->string('status')->default('unpaid'); // unpaid|processing|shipped|done|cancelled
            $t->string('tracking_no')->nullable();
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sub_order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->unsignedBigInteger('price');
            $t->unsignedInteger('qty');
        });

        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('rating');
            $t->text('body')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'product_id']);
        });
    }
};
