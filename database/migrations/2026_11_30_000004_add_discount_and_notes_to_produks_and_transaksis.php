<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->enum('diskon_tipe', ['persen', 'nominal'])->default('persen')->after('harga_modal');
            $table->decimal('diskon_nilai', 12, 2)->default(0)->after('diskon_tipe');
            $table->text('catatan')->nullable()->after('deskripsi');
        });

        Schema::table('transaksis', function (Blueprint $table) {
            $table->text('catatan')->nullable()->after('kembalian');
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', fn (Blueprint $table) => $table->dropColumn('catatan'));
        Schema::table('produks', fn (Blueprint $table) => $table->dropColumn(['diskon_tipe', 'diskon_nilai', 'catatan']));
    }
};
