<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_transaksis', function (Blueprint $table) {
            $table->decimal('harga_asli_snapshot', 12, 2)->default(0)->after('harga_snapshot');
            $table->decimal('diskon_nilai_snapshot', 12, 2)->default(0)->after('harga_asli_snapshot');
            $table->enum('diskon_tipe_snapshot', ['persen', 'nominal'])->default('persen')->after('diskon_nilai_snapshot');
            $table->decimal('harga_modal_snapshot', 12, 2)->default(0)->after('diskon_tipe_snapshot');
        });
    }

    public function down(): void
    {
        Schema::table('detail_transaksis', fn (Blueprint $table) => $table->dropColumn(['harga_asli_snapshot', 'diskon_nilai_snapshot', 'diskon_tipe_snapshot', 'harga_modal_snapshot']));
    }
};
