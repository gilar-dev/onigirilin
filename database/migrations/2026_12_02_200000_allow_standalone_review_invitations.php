<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('review_invitations', function (Blueprint $table): void {
            $table->foreignId('order_id')->nullable()->change();
            $table->timestamp('expires_at')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('review_invitations')->whereNull('order_id')->orWhereNull('expires_at')->exists()) {
            throw new RuntimeException('Undangan tanpa pesanan atau tanggal kedaluwarsa masih digunakan.');
        }
        Schema::table('review_invitations', function (Blueprint $table): void {
            $table->foreignId('order_id')->change();
            $table->timestamp('expires_at')->change();
        });
    }
};
