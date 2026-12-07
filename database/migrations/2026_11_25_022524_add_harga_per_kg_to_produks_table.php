<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            // Menambah kolom harga_jual_kg setelah harga_jual
            $table->decimal('harga_jual_kg', 12, 2)->nullable()->after('harga_jual');
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn('harga_jual_kg');
        });
    }
};
