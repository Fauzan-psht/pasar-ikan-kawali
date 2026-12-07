<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->enum('status', [
                'pending_payment', 'pending_whatsapp', 'confirmed', 'processing',
                'ready', 'completed', 'cancelled', 'expired',
            ])->default('pending_payment')->change();
            $table->timestamp('whatsapp_expires_at')->nullable()->after('status');
            $table->index(['status', 'whatsapp_expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('pesanans')->where('status', 'pending_whatsapp')->exists()) {
            throw new RuntimeException('Expire or confirm pending WhatsApp orders before rolling back this migration.');
        }

        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropIndex(['status', 'whatsapp_expires_at']);
            $table->dropColumn('whatsapp_expires_at');
            $table->enum('status', [
                'pending_payment', 'confirmed', 'processing',
                'ready', 'completed', 'cancelled', 'expired',
            ])->default('pending_payment')->change();
        });
    }
};
