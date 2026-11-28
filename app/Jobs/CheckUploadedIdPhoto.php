<?php

namespace App\Jobs;

use App\Models\DocumentRequest;
use App\Models\Resident;
use App\Support\PhotoCheck\UploadPhotoCheckService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Photo check for a registration ID or a document request's uploads.
 * Queued like CheckConcernPhoto, so the resident never waits for the AI check.
 */
class CheckUploadedIdPhoto implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    /** Seconds the worker allows: the AI call can take up to about a minute with its retry. */
    public int $timeout = 120;

    public const RESIDENT = 'resident';

    public const DOCUMENT_REQUEST = 'document_request';

    public function __construct(public string $kind, public int $id) {}

    public function handle(UploadPhotoCheckService $service): void
    {
        if ($this->kind === self::RESIDENT && $resident = Resident::find($this->id)) {
            $service->checkResidentId($resident);
        } elseif ($this->kind === self::DOCUMENT_REQUEST && $document = DocumentRequest::find($this->id)) {
            $service->checkDocumentRequest($document);
        }
    }
}
