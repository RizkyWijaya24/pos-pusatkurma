<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fixed_expenses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->default('Operasional & Packing');
            $table->string('branch')->nullable();
            $table->string('allocation_mode')->default('split_even'); // split_even | center_only
            $table->string('billing_cycle')->default('monthly'); // monthly | yearly | one_time
            $table->unsignedBigInteger('amount');
            $table->date('effective_start');
            $table->date('effective_end')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_active', 'branch']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fixed_expenses');
    }
};
