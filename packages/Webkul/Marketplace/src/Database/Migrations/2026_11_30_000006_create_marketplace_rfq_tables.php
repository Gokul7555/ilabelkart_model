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
        Schema::create('marketplace_rfqs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('reference', 30)->unique();
            $table->unsignedInteger('customer_id');
            $table->string('label_type', 50);
            $table->string('material', 50);
            $table->string('print_method', 50)->nullable();
            $table->string('finish', 50)->nullable();
            $table->unsignedInteger('width_mm');
            $table->unsignedInteger('height_mm');
            $table->unsignedSmallInteger('colors')->nullable();
            $table->unsignedInteger('quantity');
            $table->date('needed_by');
            $table->text('description')->nullable();
            $table->json('artwork')->nullable();
            $table->string('status', 20)->default('open');
            $table->timestamp('expires_at');
            $table->unsignedInteger('accepted_quote_id')->nullable();
            $table->unsignedInteger('order_id')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index(['customer_id', 'status']);
            $table->index('status');

            $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
            $table->foreign('order_id')->references('id')->on('orders')->nullOnDelete();
        });

        Schema::create('marketplace_rfq_invites', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('rfq_id');
            $table->unsignedInteger('vendor_id');
            $table->timestamp('passed_at')->nullable();
            $table->string('pass_reason', 500)->nullable();
            $table->timestamps();

            $table->unique(['rfq_id', 'vendor_id']);

            $table->foreign('rfq_id')->references('id')->on('marketplace_rfqs')->cascadeOnDelete();
            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->cascadeOnDelete();
        });

        Schema::create('marketplace_rfq_quotes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('rfq_id');
            $table->unsignedInteger('vendor_id');
            $table->decimal('unit_price', 12, 4);
            $table->unsignedSmallInteger('lead_time_days');
            $table->date('valid_until');
            $table->string('note', 1000)->nullable();
            $table->string('status', 20)->default('submitted');
            $table->timestamps();

            $table->unique(['rfq_id', 'vendor_id']);

            $table->foreign('rfq_id')->references('id')->on('marketplace_rfqs')->cascadeOnDelete();
            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->restrictOnDelete();
        });

        Schema::table('marketplace_rfqs', function (Blueprint $table) {
            $table->foreign('accepted_quote_id')->references('id')->on('marketplace_rfq_quotes')->nullOnDelete();
        });

        Schema::table('marketplace_vendor_products', function (Blueprint $table) {
            $table->string('source', 20)->default('catalog')->after('vendor_id');
            $table->unsignedInteger('rfq_quote_id')->nullable()->unique()->after('source');

            $table->index('source');

            $table->foreign('rfq_quote_id')->references('id')->on('marketplace_rfq_quotes')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marketplace_vendor_products', function (Blueprint $table) {
            $table->dropForeign(['rfq_quote_id']);
            $table->dropUnique(['rfq_quote_id']);
            $table->dropIndex(['source']);
            $table->dropColumn(['source', 'rfq_quote_id']);
        });

        Schema::table('marketplace_rfqs', function (Blueprint $table) {
            $table->dropForeign(['accepted_quote_id']);
        });

        Schema::dropIfExists('marketplace_rfq_quotes');
        Schema::dropIfExists('marketplace_rfq_invites');
        Schema::dropIfExists('marketplace_rfqs');
    }
};
