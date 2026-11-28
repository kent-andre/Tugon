<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes for the columns the pages filter on (a resident's own reports and
 * requests, status tabs, request history). SQLite does not index foreign key
 * columns on its own.
 *
 * Also drops document_requests_legacy and announcements_legacy, left behind by
 * the Step 6 migrations, but only when they are empty, so no data is lost.
 */
return new class extends Migration
{
    /**
     * @var array<string, list<string>>
     */
    private array $indexes = [
        'concerns' => ['resident_id', 'status'],
        'document_requests' => ['resident_id'],
        'document_request_logs' => ['document_request_id'],
        'residents' => ['status'],
        'blotters' => ['status'],
    ];

    /**
     * @var list<string>
     */
    private array $legacyTables = ['document_requests_legacy', 'announcements_legacy'];

    public function up(): void
    {
        foreach ($this->indexes as $tableName => $columns) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName, $columns) {
                foreach ($columns as $column) {
                    if (! Schema::hasIndex($tableName, [$column])) {
                        $table->index($column);
                    }
                }
            });
        }

        foreach ($this->legacyTables as $legacyTable) {
            if (Schema::hasTable($legacyTable) && DB::table($legacyTable)->doesntExist()) {
                Schema::drop($legacyTable);
            }
        }
    }

    /**
     * The empty legacy tables are not recreated; the Step 6 migrations already
     * handle them being missing when rolled back.
     */
    public function down(): void
    {
        foreach ($this->indexes as $tableName => $columns) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName, $columns) {
                foreach ($columns as $column) {
                    if (Schema::hasIndex($tableName, "{$tableName}_{$column}_index")) {
                        $table->dropIndex([$column]);
                    }
                }
            });
        }
    }
};
