<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('promos')) {
            return;
        }

        // Ubah enum discount_type ke VARCHAR agar mendukung 'free_gift' (Hadiah Produk Gratis min. belanja)
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `promos` MODIFY COLUMN `discount_type` VARCHAR(30) NOT NULL DEFAULT 'percent'");
        } elseif (DB::getDriverName() === 'sqlite') {
            Schema::table('promos', function (Blueprint $table) {
                $table->string('discount_type', 30)->default('percent')->change();
            });
        }

        if (!Schema::hasColumn('promos', 'gift_allow_multiple')) {
            Schema::table('promos', function (Blueprint $table) {
                $table->boolean('gift_allow_multiple')->default(false)->after('get_qty');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('promos')) {
            return;
        }

        if (Schema::hasColumn('promos', 'gift_allow_multiple')) {
            Schema::table('promos', function (Blueprint $table) {
                $table->dropColumn('gift_allow_multiple');
            });
        }
    }
};
