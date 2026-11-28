<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The manual Verify / Flag buttons on the admin Concerns page are replaced by the
 * "Rejected" status (with a reason the resident sees). The automatic photo check
 * columns (photo_check_status, photo_flags, ...) are not touched.
 *
 * Flag reasons already written by officials are moved into internal_notes first,
 * so nothing an official typed is lost.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('concerns', 'verification')) {
            return;
        }

        DB::table('concerns')
            ->where('verification', 'flagged')
            ->whereNotNull('flag_reason')
            ->where('flag_reason', '!=', '')
            ->orderBy('id')
            ->get(['id', 'flag_reason', 'internal_notes'])
            ->each(function (object $concern): void {
                $note = 'Flagged earlier: '.$concern->flag_reason;
                $notes = trim((string) $concern->internal_notes);

                DB::table('concerns')->where('id', $concern->id)->update([
                    'internal_notes' => $notes === '' ? $note : $notes."\n".$note,
                ]);
            });

        Schema::table('concerns', function (Blueprint $table) {
            $table->dropColumn(['verification', 'flag_reason']);
        });
    }

    public function down(): void
    {
        Schema::table('concerns', function (Blueprint $table) {
            $table->string('verification')->default('unverified')->after('status');
            $table->text('flag_reason')->nullable()->after('verification');
        });
    }
};
