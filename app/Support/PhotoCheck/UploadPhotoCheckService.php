<?php

namespace App\Support\PhotoCheck;

use App\Models\DocumentRequest;
use App\Models\Resident;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Photo check for ID uploads: the valid ID at registration and the files on a document request.
 * Same idea as PhotoCheckService for concern photos: basic file checks always run, the Claude
 * check runs on top when PHOTO_CHECK_DRIVER=ai. It only flags for an official; it never rejects.
 */
class UploadPhotoCheckService
{
    /**
     * Basic flags that make sense for an ID. Photo age and GPS are left out: an older photo of
     * an ID, or one taken outside the barangay, is normal.
     */
    private const ID_CODES = ['too_small', 'screenshot', 'edited', 'ai_label', 'ai_label_edit', 'ai_settings', 'ai_tool', 'ai_size'];

    /** Checks the valid ID a resident uploaded when registering. */
    public function checkResidentId(Resident $resident): string
    {
        $path = $resident->valid_id_path ? Storage::disk('local')->path($resident->valid_id_path) : null;

        $result = $this->check($path, $resident->id_type ?: 'Valid ID', function (string $sha, ?string $dhash) use ($resident): array {
            // Another account registered with the same ID photo
            return Resident::query()
                ->whereKeyNot($resident->id)
                ->where(fn ($q) => $q->where('id_sha256', $sha)->orWhereNotNull('id_dhash'))
                ->get(['id', 'first_name', 'last_name', 'id_sha256', 'id_dhash'])
                ->map(fn (Resident $r): array => [
                    'tracking_code' => trim("{$r->first_name} {$r->last_name}") ?: "Resident #{$r->id}",
                    'photo_sha256' => $r->id_sha256,
                    'photo_dhash' => $r->id_dhash,
                ])
                ->all();
        });

        $resident->forceFill([
            'id_check' => $result['check'],
            'id_sha256' => $result['sha256'],
            'id_dhash' => $result['dhash'],
        ])->save();

        return $result['check']['status'];
    }

    /** Checks every image on a document request (valid ID, medical certificate). PDFs are skipped. */
    public function checkDocumentRequest(DocumentRequest $document): void
    {
        $files = $document->files ?? [];

        foreach ($files as $i => $file) {
            $path = isset($file['path']) ? Storage::disk('local')->path($file['path']) : null;
            if ($path && is_file($path) && ! @getimagesize($path)) {
                continue;
            }
            $expected = ($file['label'] ?? 'Valid ID') === 'Medical certificate' ? 'a medical certificate' : 'a valid government or school ID';
            $files[$i]['check'] = $this->check($path, $expected)['check'];
        }

        $document->forceFill(['files' => $files])->save();
    }

    /**
     * @param  callable|null  $findMatches  fn(string $sha256, ?string $dhash): earlier uploads to compare against
     * @return array{check: array{status: string, flags: array, source: string, checked_at: string}, sha256: ?string, dhash: ?string}
     */
    private function check(?string $path, string $expected, ?callable $findMatches = null): array
    {
        if (! $path || ! is_file($path)) {
            return $this->result('error', [BasicPhotoChecker::flag('no_file', 'File is missing on the server', 'info')], 'basic');
        }

        $config = config('photo_check');
        @ini_set('memory_limit', '256M');

        try {
            $basic = (new BasicPhotoChecker($config))->check($path, ['reported_at' => now()->toDateTimeImmutable()], $findMatches);
        } catch (Throwable $e) {
            Log::warning('ID photo check failed: '.$e->getMessage());

            return $this->result('error', [BasicPhotoChecker::flag('check_failed', 'Photo could not be checked', 'info')], 'basic');
        }

        $flags = array_values(array_filter($basic['flags'], fn (array $f): bool => in_array($f['code'], [...self::ID_CODES, 'duplicate', 'near_duplicate'], true)));
        // On an ID, the same photo as another account is the warning, not "an earlier report"
        $flags = array_map(fn (array $f): array => match ($f['code']) {
            'duplicate' => ['label' => 'Same ID photo as another account'] + $f,
            'near_duplicate' => ['label' => 'Very similar to the ID photo of another account'] + $f,
            default => $f,
        }, $flags);

        $source = 'basic';
        $driver = $config['driver'] ?? 'basic';
        if ($driver === 'ai' || $driver === 'sightengine') {
            try {
                $aiFlags = $driver === 'sightengine'
                    ? (new SightenginePhotoChecker($config['sightengine'] ?? []))->check($path)['flags']
                    : (new ClaudePhotoChecker($config['ai'] ?? []))->checkDocument($path, $expected)['flags'];
                $flags = array_merge($flags, $aiFlags);
                $source = 'basic+ai';
            } catch (Throwable $e) {
                Log::warning('AI ID photo check failed, using basic checks only: '.$e->getMessage());
                $source = 'basic+ai_failed';
            }
        }

        return $this->result(BasicPhotoChecker::statusFor($flags), $flags, $source, $basic['sha256'], $basic['dhash']);
    }

    private function result(string $status, array $flags, string $source, ?string $sha = null, ?string $dhash = null): array
    {
        return [
            'check' => ['status' => $status, 'flags' => $flags, 'source' => $source, 'checked_at' => now()->toIso8601String()],
            'sha256' => $sha,
            'dhash' => $dhash,
        ];
    }
}
