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
        Schema::table('books', function (Blueprint $table) {
            // Tambahkan kolom deleted_at untuk soft delete
            $table->timestamp('deleted_at')->nullable()->after('cover_image');
            
            // Tambahkan index untuk performa query soft delete
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Hapus index
            $table->dropIndex(['deleted_at']);
            
            // Hapus kolom deleted_at
            $table->dropColumn('deleted_at');
        });
    }
};
