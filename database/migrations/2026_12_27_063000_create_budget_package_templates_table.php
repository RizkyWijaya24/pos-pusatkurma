<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('budget_package_templates')) {
            return;
        }

        Schema::create('budget_package_templates', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->unsignedBigInteger('target_budget')->index();
            $table->string('occasion', 40)->default('umroh')->index();
            $table->unsignedSmallInteger('package_count')->default(1);
            $table->string('price_mode', 20)->default('retail');
            $table->json('items');
            $table->text('notes')->nullable();
            $table->boolean('show_in_shop')->default(false)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_package_templates');
    }
};
