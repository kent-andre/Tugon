<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Katarungang Pambarangay: the Pangkat ng Tagapagkasundo (3 Lupon members, the first
// is the Pangkat Chairman), and why a case got a CFA or was dismissed.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blotters', function (Blueprint $table) {
            $table->json('pangkat_members')->nullable()->after('mediator');
            $table->dateTime('pangkat_at')->nullable()->after('pangkat_members');
            $table->string('close_reason')->nullable()->after('settlement');
        });
    }

    public function down(): void
    {
        Schema::table('blotters', function (Blueprint $table) {
            $table->dropColumn(['pangkat_members', 'pangkat_at', 'close_reason']);
        });
    }
};
