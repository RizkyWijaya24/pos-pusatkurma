<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 60)->nullable()->unique();
            $table->enum('scope', ['both', 'pos', 'shop'])->default('both');
            $table->enum('target_type', ['all', 'category', 'product'])->default('all');
            $table->string('target_category')->nullable();
            $table->enum('discount_type', ['percent', 'fixed', 'buy_x_get_y'])->default('percent');
            $table->unsignedInteger('discount_value')->default(0);
            $table->unsignedInteger('buy_qty')->nullable();
            $table->unsignedInteger('get_qty')->nullable();
            $table->unsignedInteger('max_discount')->nullable();
            $table->unsignedInteger('min_purchase')->default(0);
            $table->string('branch', 100)->nullable();
            $table->boolean('exclude_wholesale')->default(true);
            $table->boolean('exclude_loyalty_points')->default(true);
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'scope', 'code']);
        });

        Schema::create('promo_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promo_id')->constrained('promos')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['promo_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_products');
        Schema::dropIfExists('promos');
    }
};
