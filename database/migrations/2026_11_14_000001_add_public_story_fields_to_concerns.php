<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * "Fixed in Alejal" stories on the home page.
 * Officials choose which resolved reports to show, write one short public line,
 * and can add a photo of the fix. The resident's description, name and own photo
 * are never shown publicly.
 * resolved_at records when a report was marked resolved, so "fixed in N days" is exact.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('concerns', function (Blueprint $table) {
            if (! Schema::hasColumn('concerns', 'resolved_at')) {
                $table->timestamp('resolved_at')->nullable()->after('status');
            }
            $table->boolean('story_public')->default(false)->after('public_update');
            $table->string('story_note', 160)->nullable()->after('story_public');
            $table->string('story_photo_path')->nullable()->after('story_note');
        });

        // Reports already resolved: their last update is the best guess for when
        DB::table('concerns')->where('status', 'resolved')->whereNull('resolved_at')
            ->update(['resolved_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('concerns', function (Blueprint $table) {
            $table->dropColumn(['story_public', 'story_note', 'story_photo_path', 'resolved_at']);
        });
    }
};
