<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_code', 30)->unique();
            $table->string('name');
            $table->string('phone_normalized', 20)->unique();
            $table->string('tier', 20)->default('retail'); // retail | reseller
            $table->string('referral_code', 24)->unique();
            $table->foreignId('referred_by_member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->integer('points_balance')->default(0);
            $table->unsignedInteger('lifetime_points_earned')->default(0);
            $table->string('registered_branch', 100)->default('Cabang Rumah');
            $table->foreignId('registered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tier', 'is_active']);
            $table->index('name');
        });

        Schema::create('loyalty_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->decimal('earn_rate_percent', 5, 2)->default(1.50);
            $table->unsignedInteger('point_value_idr')->default(1);
            $table->unsignedInteger('min_transaction_for_earn')->default(50000);
            $table->unsignedInteger('min_points_to_redeem')->default(5000);
            $table->decimal('max_redeem_percent', 5, 2)->default(50.00);
            $table->json('exclude_wholesale_units')->nullable();
            $table->boolean('exclude_tiered_price_items')->default(true);
            $table->boolean('exclude_manual_discounted_bill')->default(true);
            $table->boolean('exclude_affiliated_transactions')->default(true);
            $table->string('expiry_mode', 30)->default('rolling_months'); // rolling_months | annual_syawal | never
            $table->unsignedSmallInteger('expiry_months')->default(12);
            $table->date('syawal_expiry_date')->nullable();
            $table->unsignedInteger('referral_bonus_points')->default(0);
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('reseller_price')->nullable()->after('selling_price');
            $table->boolean('is_point_eligible')->default(true)->after('is_active');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('member_id')->nullable()->after('affiliate_id')->constrained('members')->nullOnDelete();
            $table->string('member_tier_applied', 20)->nullable()->after('member_id');
            $table->unsignedInteger('points_redeemed')->default(0)->after('discount');
            $table->unsignedInteger('points_discount')->default(0)->after('points_redeemed');
            $table->integer('points_earned')->default(0)->after('points_discount');
            $table->unsignedInteger('point_eligible_subtotal')->default(0)->after('points_earned');

            $table->index('member_id');
        });

        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->decimal('qty', 10, 3);
            $table->string('unit', 30);
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('cost_price')->default(0);
            $table->string('pricing_mode', 20)->default('retail'); // retail | tier_qty | reseller
            $table->boolean('is_point_eligible')->default(true);
            $table->unsignedInteger('line_subtotal');
            $table->timestamps();

            $table->index(['transaction_id', 'product_id']);
        });

        Schema::create('member_point_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->string('type', 30); // earn | redeem | expire | void_earn | void_redeem | referral_bonus | adjustment
            $table->integer('points'); // signed: + earn, - redeem/expire/void_earn
            $table->integer('remaining_points')->nullable(); // FIFO remaining for earn/referral_bonus rows
            $table->integer('balance_after');
            $table->unsignedBigInteger('eligible_amount')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->string('branch', 100)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('description');
            $table->timestamps();

            $table->index(['member_id', 'expires_at', 'remaining_points'], 'mpl_fifo_expiry_idx');
            $table->index(['transaction_id', 'type'], 'mpl_trx_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_point_ledgers');
        Schema::dropIfExists('transaction_items');

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['member_id']);
            $table->dropIndex(['member_id']);
            $table->dropColumn([
                'member_id',
                'member_tier_applied',
                'points_redeemed',
                'points_discount',
                'points_earned',
                'point_eligible_subtotal',
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['reseller_price', 'is_point_eligible']);
        });

        Schema::dropIfExists('loyalty_settings');
        Schema::dropIfExists('members');
    }
};
