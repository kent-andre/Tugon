<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Public email of an official, shown in their card on the About page.
     */
    public function up(): void
    {
        Schema::table('officials', function (Blueprint $table) {
            $table->string('email', 120)->nullable()->after('contact');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('officials', function (Blueprint $table) {
            $table->dropColumn('email');
        });
    }
};
