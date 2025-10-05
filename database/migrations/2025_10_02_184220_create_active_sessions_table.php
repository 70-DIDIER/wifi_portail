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
        Schema::create('active_sessions', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->nullable()->index('user_id');
            $table->string('mac_address', 17)->index('idx_active_sessions_mac');
            $table->string('ip_address', 15)->nullable();
            $table->integer('package_id')->nullable()->index('package_id');
            $table->timestamp('start_time')->nullable()->useCurrent();
            $table->timestamp('end_time')->nullable();
            $table->bigInteger('data_used_mb')->nullable()->default(0);
            $table->boolean('is_active')->nullable()->default(true)->index('idx_active_sessions_active');
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('active_sessions');
    }
};
