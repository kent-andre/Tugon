<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Optional details shown in the official's pop-up card on the About page.
     */
    public function up(): void
    {
        Schema::table('officials', function (Blueprint $table) {
            $table->date('birthdate')->nullable()->after('term');
            $table->text('bio')->nullable()->after('birthdate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('officials', function (Blueprint $table) {
            $table->dropColumn(['birthdate', 'bio']);
        });
    }
};
