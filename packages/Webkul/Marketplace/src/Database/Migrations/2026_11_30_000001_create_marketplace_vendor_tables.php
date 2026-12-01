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
        Schema::create('marketplace_vendors', function (Blueprint $table) {
            $table->increments('id');
            $table->string('company_name');
            $table->string('slug')->unique();
            $table->string('legal_name')->nullable();
            $table->string('business_type', 50)->nullable();
            $table->string('gstin', 15)->nullable();
            $table->string('pan', 10)->nullable();
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->string('website')->nullable();
            $table->string('address_line1')->nullable();
            $table->string('address_line2')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('pincode', 10)->nullable();
            $table->text('about')->nullable();
            $table->string('status', 30)->default('onboarding');
            $table->text('review_note')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedInteger('reviewed_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index('status');

            $table->foreign('reviewed_by')->references('id')->on('admins')->nullOnDelete();
        });

        Schema::create('marketplace_vendor_users', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('vendor_id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('mobile', 20);
            $table->string('password');
            $table->string('role', 20)->default('owner');
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('mobile_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->cascadeOnDelete();
        });

        Schema::create('marketplace_vendor_password_resets', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('marketplace_vendor_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('vendor_id');
            $table->string('type', 30);
            $table->string('number', 50)->nullable();
            $table->string('path');
            $table->string('original_name');
            $table->string('status', 20)->default('pending');
            $table->string('rejection_reason', 500)->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedInteger('reviewed_by')->nullable();
            $table->timestamps();

            $table->unique(['vendor_id', 'type']);
            $table->index('status');

            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->cascadeOnDelete();
            $table->foreign('reviewed_by')->references('id')->on('admins')->nullOnDelete();
        });

        Schema::create('marketplace_vendor_bank_accounts', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('vendor_id')->unique();
            $table->string('account_holder');
            $table->text('account_number');
            $table->string('account_last4', 4);
            $table->string('ifsc', 11);
            $table->string('bank_name');
            $table->string('branch')->nullable();
            $table->string('status', 20)->default('pending');
            $table->string('rejection_reason', 500)->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedInteger('reviewed_by')->nullable();
            $table->timestamps();

            $table->index('status');

            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->cascadeOnDelete();
            $table->foreign('reviewed_by')->references('id')->on('admins')->nullOnDelete();
        });

        Schema::create('marketplace_vendor_certificates', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('vendor_id');
            $table->string('type', 30);
            $table->string('number', 100);
            $table->date('issued_on');
            $table->date('expires_on');
            $table->string('path');
            $table->string('original_name');
            $table->string('status', 20)->default('pending');
            $table->string('rejection_reason', 500)->nullable();
            $table->timestamp('expiry_notified_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedInteger('reviewed_by')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('expires_on');

            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->cascadeOnDelete();
            $table->foreign('reviewed_by')->references('id')->on('admins')->nullOnDelete();
        });

        Schema::create('marketplace_vendor_capabilities', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('vendor_id')->unique();
            $table->json('print_methods')->nullable();
            $table->json('materials')->nullable();
            $table->json('machines')->nullable();
            $table->unsignedSmallInteger('max_colors')->nullable();
            $table->unsignedInteger('min_size_mm')->nullable();
            $table->unsignedInteger('max_size_mm')->nullable();
            $table->unsignedInteger('monthly_capacity')->nullable();
            $table->unsignedSmallInteger('lead_time_days')->nullable();
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('marketplace_vendors')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_vendor_capabilities');
        Schema::dropIfExists('marketplace_vendor_certificates');
        Schema::dropIfExists('marketplace_vendor_bank_accounts');
        Schema::dropIfExists('marketplace_vendor_documents');
        Schema::dropIfExists('marketplace_vendor_password_resets');
        Schema::dropIfExists('marketplace_vendor_users');
        Schema::dropIfExists('marketplace_vendors');
    }
};
