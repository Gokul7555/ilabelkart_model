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
        Schema::create('marketplace_vendor_products', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('vendor_id');
            $table->unsignedInteger('product_id')->nullable()->unique();
            $table->unsignedInteger('category_id')->nullable();
            $table->string('sku', 64);
            $table->string('name');
            $table->string('label_type', 50);
            $table->string('material', 50);
            $table->string('size', 100);
            $table->string('finish', 50)->nullable();
            $table->text('description')->nullable();
            $table->json('photos')->nullable();
            $table->unsignedInteger('moq');
            $table->json('price_tiers');
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('reorder_level')->default(0);
            $table->unsignedSmallInteger('lead_time_days');
            $table->string('required_certificate', 30)->nullable();
            $table->string('status', 20)->default('draft');
            $table->boolean('is_hidden')->default(false);
            $table->string('review_note', 1000)->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedInteger('reviewed_by')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('low_stock_notified_at')->nullable();
            $table->timestamps();

            $table->unique(['vendor_id', 'sku']);
            $table->index('status');

            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->cascadeOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->nullOnDelete();
            $table->foreign('category_id')->references('id')->on('categories')->nullOnDelete();
            $table->foreign('reviewed_by')->references('id')->on('admins')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_vendor_products');
    }
};
