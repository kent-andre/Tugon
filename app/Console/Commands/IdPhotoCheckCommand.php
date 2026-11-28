<?php

namespace App\Console\Commands;

use App\Models\DocumentRequest;
use App\Models\Resident;
use App\Support\PhotoCheck\UploadPhotoCheckService;
use Illuminate\Console\Command;

/**
 * Photo check for ID uploads made before the check existed (or to re-check them).
 *
 *   php artisan id-photo-check DOC-2026-0014   one document request
 *   php artisan id-photo-check --pending       every registration ID and document upload not checked yet
 */
class IdPhotoCheckCommand extends Command
{
    protected $signature = 'id-photo-check {ref? : Document request ref, e.g. DOC-2026-0014} {--pending}';

    protected $description = 'Run the photo check on registration IDs and document request uploads';

    public function handle(UploadPhotoCheckService $service): int
    {
        if ($ref = $this->argument('ref')) {
            $document = DocumentRequest::where('ref', $ref)->first();
            if (! $document) {
                $this->error("No document request {$ref}.");

                return self::FAILURE;
            }
            $service->checkDocumentRequest($document);
            $this->printDocument($document->fresh());

            return self::SUCCESS;
        }

        if (! $this->option('pending')) {
            $this->error('Give a document request ref or --pending.');

            return self::FAILURE;
        }

        // Oldest first so a duplicate ID points at the earlier account
        $residents = Resident::whereNotNull('valid_id_path')->whereNull('id_check')->orderBy('id')->get();
        foreach ($residents as $resident) {
            $this->line("Resident #{$resident->id}: ".$service->checkResidentId($resident));
        }

        $documents = DocumentRequest::orderBy('id')->get()
            ->filter(fn (DocumentRequest $d): bool => collect($d->files ?? [])->contains(fn (array $f): bool => ! isset($f['check'])));
        foreach ($documents as $document) {
            $service->checkDocumentRequest($document);
            $this->printDocument($document->fresh());
        }

        $this->info("Checked {$residents->count()} registration IDs and {$documents->count()} document requests.");

        return self::SUCCESS;
    }

    private function printDocument(DocumentRequest $document): void
    {
        foreach ($document->files ?? [] as $file) {
            $this->line("{$document->ref} {$file['label']}: ".($file['check']['status'] ?? 'skipped (not an image)'));
        }
    }
}
