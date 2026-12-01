<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('marketplace_vendors', function (Blueprint $table) {
            $table->decimal('commission_rate', 5, 2)->nullable()->after('status');
        });

        Schema::table('marketplace_sub_orders', function (Blueprint $table) {
            $table->timestamp('refunded_at')->nullable()->after('refund_amount');
            $table->unsignedInteger('refund_id')->nullable()->after('refunded_at');

            $table->foreign('refund_id')->references('id')->on('refunds')->nullOnDelete();
        });

        Schema::create('marketplace_commission_rules', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category_id')->unique();
            $table->decimal('rate', 5, 2);
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories')->cascadeOnDelete();
        });

        Schema::create('marketplace_payouts', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('vendor_id');
            $table->string('reference', 50)->unique();
            $table->date('period_end');
            $table->string('status', 20);
            $table->unsignedInteger('line_count')->default(0);
            $table->decimal('gross_amount', 12, 4)->default(0);
            $table->decimal('commission_amount', 12, 4)->default(0);
            $table->decimal('tds_amount', 12, 4)->default(0);
            $table->decimal('adjustment_amount', 12, 4)->default(0);
            $table->decimal('net_amount', 12, 4)->default(0);
            $table->string('bank_account_holder')->nullable();
            $table->string('bank_account_last4', 4)->nullable();
            $table->string('bank_ifsc', 11)->nullable();
            $table->string('bank_name')->nullable();
            $table->string('hold_reason', 500)->nullable();
            $table->timestamp('held_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->unsignedInteger('released_by')->nullable();
            $table->string('utr_number', 50)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->unsignedInteger('paid_by')->nullable();
            $table->timestamps();

            $table->index(['vendor_id', 'status']);
            $table->index('status');

            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->restrictOnDelete();
            $table->foreign('released_by')->references('id')->on('admins')->nullOnDelete();
            $table->foreign('paid_by')->references('id')->on('admins')->nullOnDelete();
        });

        Schema::create('marketplace_settlement_lines', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('vendor_id');
            $table->unsignedInteger('sub_order_id')->nullable()->unique();
            $table->unsignedInteger('payout_id')->nullable();
            $table->string('type', 20);
            $table->string('description');
            $table->decimal('gross_amount', 12, 4)->default(0);
            $table->decimal('commission_rate', 7, 4)->default(0);
            $table->decimal('commission_amount', 12, 4)->default(0);
            $table->decimal('tds_rate', 7, 4)->default(0);
            $table->decimal('tds_amount', 12, 4)->default(0);
            $table->decimal('net_amount', 12, 4)->default(0);
            $table->timestamp('eligible_at');
            $table->unsignedInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['vendor_id', 'payout_id']);

            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->restrictOnDelete();
            $table->foreign('sub_order_id')->references('id')->on('marketplace_sub_orders')->restrictOnDelete();
            $table->foreign('payout_id')->references('id')->on('marketplace_payouts')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('admins')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_settlement_lines');
        Schema::dropIfExists('marketplace_payouts');
        Schema::dropIfExists('marketplace_commission_rules');

        Schema::table('marketplace_sub_orders', function (Blueprint $table) {
            $table->dropForeign(['refund_id']);
            $table->dropColumn(['refunded_at', 'refund_id']);
        });

        Schema::table('marketplace_vendors', function (Blueprint $table) {
            $table->dropColumn('commission_rate');
        });
    }
};
