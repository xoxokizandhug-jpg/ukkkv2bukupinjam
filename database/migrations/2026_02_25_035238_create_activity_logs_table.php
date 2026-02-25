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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('log_type'); // system, security, transaction, user_management
            $table->string('activity'); // activity description
            $table->text('description')->nullable();
            $table->string('module')->nullable(); // books, members, transactions, settings
            $table->unsignedBigInteger('performed_by')->nullable(); // user yang melakukan aksi
            $table->string('performed_by_type')->nullable(); // admin atau member
            $table->unsignedBigInteger('target_id')->nullable(); // target user (jika ada)
            $table->string('target_type')->nullable(); // admin atau member
            $table->json('metadata')->nullable(); // data tambahan
            $table->string('ip_address')->nullable();
            $table->timestamps();
            
            $table->index(['log_type', 'activity']);
            $table->index('performed_by');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
