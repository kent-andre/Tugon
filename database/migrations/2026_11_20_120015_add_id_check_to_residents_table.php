<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Photo check of the valid ID uploaded at registration (same idea as the concern photo check).
     */
    public function up(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            // {status: pending|clear|flagged|error, flags: [...], source: basic|basic+ai|basic+ai_failed, checked_at}
            $table->json('id_check')->nullable();
            // Same ID photo used by another account
            $table->char('id_sha256', 64)->nullable()->index();
            $table->char('id_dhash', 16)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->dropIndex(['id_sha256']);
            $table->dropColumn(['id_check', 'id_sha256', 'id_dhash']);
        });
    }
};
