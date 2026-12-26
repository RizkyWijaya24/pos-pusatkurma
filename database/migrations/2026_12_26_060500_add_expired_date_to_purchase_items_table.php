<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('purchase_items') && !Schema::hasColumn('purchase_items', 'expired_date')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                $table->date('expired_date')->nullable()->index()->after('update_product_cost');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('purchase_items') && Schema::hasColumn('purchase_items', 'expired_date')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                $table->dropIndex(['expired_date']);
                $table->dropColumn('expired_date');
            });
        }
    }
};
