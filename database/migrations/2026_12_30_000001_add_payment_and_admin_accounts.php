<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('calibration_records')) {
            $addFee = ! Schema::hasColumn('calibration_records', 'fee_amount');
            $addPaymentStatus = ! Schema::hasColumn('calibration_records', 'payment_status');
            $addReceiptNumber = ! Schema::hasColumn('calibration_records', 'receipt_number');
            $addPaidAt = ! Schema::hasColumn('calibration_records', 'paid_at');

            if ($addFee || $addPaymentStatus || $addReceiptNumber || $addPaidAt) {
                Schema::table('calibration_records', function (Blueprint $table) use ($addFee, $addPaymentStatus, $addReceiptNumber, $addPaidAt): void {
                    if ($addFee) {
                        $table->decimal('fee_amount', 10, 2)->default(0);
                    }
                    if ($addPaymentStatus) {
                        $table->string('payment_status', 20)->default('pending')->index();
                    }
                    if ($addReceiptNumber) {
                        $table->string('receipt_number', 40)->nullable()->unique();
                    }
                    if ($addPaidAt) {
                        $table->timestamp('paid_at')->nullable();
                    }
                });
            }
        }

        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table): void {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::table('calibration_records', function (Blueprint $table): void {
            $table->dropUnique(['receipt_number']);
            $table->dropIndex(['payment_status']);
            $table->dropColumn(['fee_amount', 'payment_status', 'receipt_number', 'paid_at']);
        });
    }
};
