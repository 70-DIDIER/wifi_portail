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
        Schema::create('payments', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->nullable()->index('user_id');
            $table->integer('package_id')->nullable()->index('package_id');
            $table->decimal('amount', 10);
            $table->string('currency', 4)->nullable()->default('FCFA');
            $table->enum('payment_method', ['orange_money', 'mtn_momo', 'moov_money']);
            $table->string('transaction_id', 100)->nullable()->index('idx_payments_transaction');
            $table->enum('payment_status', ['pending', 'completed', 'failed', 'cancelled'])->nullable()->default('pending')->index('idx_payments_status');
            $table->timestamp('payment_time')->nullable()->useCurrent();
            $table->timestamp('expiry_time')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();

            $table->unique(['transaction_id'], 'transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
