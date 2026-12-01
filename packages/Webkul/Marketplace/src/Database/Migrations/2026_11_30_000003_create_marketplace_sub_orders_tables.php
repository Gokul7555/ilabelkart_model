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
        Schema::create('marketplace_sub_orders', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('order_id');
            $table->unsignedInteger('vendor_id');
            $table->string('increment_id', 50)->unique();
            $table->string('status', 20)->default('awaiting');
            $table->unsignedInteger('customer_id')->nullable();
            $table->string('customer_email');
            $table->string('customer_name')->nullable();
            $table->decimal('base_sub_total', 12, 4)->default(0);
            $table->decimal('base_tax_amount', 12, 4)->default(0);
            $table->decimal('base_discount_amount', 12, 4)->default(0);
            $table->decimal('base_shipping_amount', 12, 4)->default(0);
            $table->decimal('base_grand_total', 12, 4)->default(0);
            $table->timestamp('accept_by')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('promised_by')->nullable();
            $table->timestamp('production_started_at')->nullable();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->string('rejection_reason', 30)->nullable();
            $table->string('rejection_note', 500)->nullable();
            $table->string('rejected_by', 10)->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancelled_by', 10)->nullable();
            $table->timestamp('cancel_requested_at')->nullable();
            $table->string('cancel_request_reason', 500)->nullable();
            $table->string('courier', 100)->nullable();
            $table->string('awb_number', 100)->nullable();
            $table->unsignedSmallInteger('packages')->nullable();
            $table->string('invoice_number', 100)->nullable();
            $table->string('invoice_path')->nullable();
            $table->boolean('is_late')->default(false);
            $table->timestamp('late_notified_at')->nullable();
            $table->string('refund_status', 20)->nullable();
            $table->decimal('refund_amount', 12, 4)->default(0);
            $table->timestamps();

            $table->index(['vendor_id', 'status']);
            $table->index('status');
            $table->index('accept_by');
            $table->index('promised_by');

            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->restrictOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
        });

        Schema::create('marketplace_sub_order_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('sub_order_id');
            $table->unsignedInteger('order_item_id');
            $table->unsignedInteger('vendor_product_id')->nullable();
            $table->string('sku');
            $table->string('name');
            $table->unsignedInteger('qty');
            $table->decimal('base_price', 12, 4)->default(0);
            $table->decimal('base_total', 12, 4)->default(0);
            $table->decimal('base_tax_amount', 12, 4)->default(0);
            $table->timestamps();

            $table->foreign('sub_order_id')->references('id')->on('marketplace_sub_orders')->cascadeOnDelete();
            $table->foreign('order_item_id')->references('id')->on('order_items')->cascadeOnDelete();
            $table->foreign('vendor_product_id')->references('id')->on('marketplace_vendor_products')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_sub_order_items');
        Schema::dropIfExists('marketplace_sub_orders');
    }
};
