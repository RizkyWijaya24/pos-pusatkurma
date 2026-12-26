<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_activity_logs')) {
            Schema::create('product_activity_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id')->nullable();
                $table->string('product_name', 255);
                $table->string('product_sku', 100)->nullable();
                $table->string('action_type', 30); // created, renamed, price_updated, status_changed, photo_updated, updated, deleted
                $table->string('source', 40)->default('admin_product'); // admin_product, purchase_hpp, purchase_quick_create, fast_upload, category_rename, shop_settings
                $table->string('summary', 500);
                $table->json('changes')->nullable();
                $table->unsignedBigInteger('changed_by')->nullable();
                $table->string('changed_by_name', 120)->nullable();
                $table->string('notes', 255)->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->foreign('product_id')
                    ->references('id')
                    ->on('products')
                    ->nullOnDelete();

                $table->foreign('changed_by')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();

                $table->index('created_at', 'idx_pal_created_at');
                $table->index(['product_id', 'created_at'], 'idx_pal_product_created');
                $table->index(['action_type', 'created_at'], 'idx_pal_action_created');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_activity_logs');
    }
};
