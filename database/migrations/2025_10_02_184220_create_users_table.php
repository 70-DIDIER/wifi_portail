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
        Schema::create('users', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('mac_address', 17)->index('idx_users_mac');
            $table->string('ip_address', 15)->nullable();
            $table->string('username', 100)->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('device_info')->nullable();
            $table->timestamp('connection_time')->nullable()->useCurrent();
            $table->timestamp('last_activity')->useCurrentOnUpdate()->nullable()->useCurrent();
            $table->enum('status', ['active', 'blocked', 'expired'])->nullable()->default('active')->index('idx_users_status');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();

            $table->unique(['mac_address'], 'mac_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
