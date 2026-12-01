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
        Schema::create('marketplace_complaints', function (Blueprint $table) {
            $table->increments('id');
            $table->string('reference', 30)->unique();
            $table->unsignedInteger('sub_order_id');
            $table->unsignedInteger('vendor_id');
            $table->unsignedInteger('customer_id')->nullable();
            $table->string('reason', 30);
            $table->string('requested_resolution', 20);
            $table->unsignedInteger('affected_qty');
            $table->text('description');
            $table->json('photos')->nullable();
            $table->string('status', 20)->default('raised');
            $table->timestamp('respond_by');
            $table->string('vendor_response', 20)->nullable();
            $table->string('vendor_note', 1000)->nullable();
            $table->timestamp('vendor_responded_at')->nullable();
            $table->timestamp('escalated_at')->nullable();
            $table->string('escalated_by', 10)->nullable();
            $table->string('resolution', 20)->nullable();
            $table->string('resolved_by', 10)->nullable();
            $table->string('admin_note', 1000)->nullable();
            $table->unsignedInteger('decided_by')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->decimal('refund_amount', 12, 4)->default(0);
            $table->string('refund_status', 20)->nullable();
            $table->unsignedInteger('refund_id')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->string('reprint_courier', 100)->nullable();
            $table->string('reprint_awb', 100)->nullable();
            $table->timestamp('reprint_dispatched_at')->nullable();
            $table->timestamps();

            $table->index(['vendor_id', 'status']);
            $table->index('status');
            $table->index('respond_by');

            $table->foreign('sub_order_id')->references('id')->on('marketplace_sub_orders')->restrictOnDelete();
            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->restrictOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
            $table->foreign('decided_by')->references('id')->on('admins')->nullOnDelete();
            $table->foreign('refund_id')->references('id')->on('refunds')->nullOnDelete();
        });

        Schema::table('marketplace_settlement_lines', function (Blueprint $table) {
            $table->unsignedInteger('complaint_id')->nullable()->unique()->after('sub_order_id');

            $table->foreign('complaint_id')->references('id')->on('marketplace_complaints')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marketplace_settlement_lines', function (Blueprint $table) {
            $table->dropForeign(['complaint_id']);
            $table->dropUnique(['complaint_id']);
            $table->dropColumn('complaint_id');
        });

        Schema::dropIfExists('marketplace_complaints');
    }
};
