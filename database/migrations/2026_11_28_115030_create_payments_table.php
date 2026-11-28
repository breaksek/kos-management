<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->string('invoice_code')->unique();

            $table->foreignId('tenant_id')
                ->constrained('tenants')
                ->restrictOnDelete();

            $table->foreignId('room_id')
                ->constrained('rooms')
                ->restrictOnDelete();

            $table->unsignedTinyInteger('billing_month');

            $table->unsignedSmallInteger('billing_year');

            $table->unsignedBigInteger('amount');

            $table->string('payment_proof')->nullable();

            $table->enum('status', [
                'unpaid',
                'pending_verification',
                'paid',
                'rejected'
            ])->default('unpaid');

            $table->text('notes')->nullable();

            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

            $table->index(
                ['billing_year', 'billing_month'],
                'payments_billing_period_index'
            );

            $table->index(
                ['tenant_id', 'billing_year', 'billing_month'],
                'payments_tenant_period_index'
            );

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
