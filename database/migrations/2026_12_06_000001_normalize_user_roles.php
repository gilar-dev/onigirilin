<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 20)->default('customer')->change();
        });

        DB::table('users')->where('role', 'costumer')->update(['role' => 'customer']);
    }

    public function down(): void
    {
        // Earlier installations used different defaults. Never restore implicit admin access.
    }
};
