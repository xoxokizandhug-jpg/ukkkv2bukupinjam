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
            $table->index('kategori');
            $table->index('judul');
            $table->index('pengarang');
            $table->index('kode_buku');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropIndex(['kategori']);
            $table->dropIndex(['judul']);
            $table->dropIndex(['pengarang']);
            $table->dropIndex(['kode_buku']);
        });
    }
};
