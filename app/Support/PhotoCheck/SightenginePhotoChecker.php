<?php

namespace App\Support\PhotoCheck;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * AI-generated image check through Sightengine's "genai" model (PHOTO_CHECK_DRIVER=sightengine).
 * Returns a 0-1 score of how likely the image was made by an AI generator. Any failure throws,
 * and the caller falls back to the basic check result, so an upload is never blocked.
 */
class SightenginePhotoChecker
{
    public function __construct(private array $config) {}

    /** @return array{flags: array, score: float} */
    public function check(string $path): array
    {
        $user = $this->config['api_user'] ?? null;
        $secret = $this->config['api_secret'] ?? null;
        if (! $user || ! $secret) {
            throw new RuntimeException('SIGHTENGINE_API_USER or SIGHTENGINE_API_SECRET is not set.');
        }

        // A smaller JPEG copy uploads fast on a slow connection. One retry if Sightengine is slow to answer.
        $response = Http::timeout((int) ($this->config['timeout'] ?? 20))
            ->retry(2, 1000, throw: false)
            ->acceptJson()
            ->attach('media', ClaudePhotoChecker::jpegCopy($path, (int) ($this->config['max_edge'] ?? 1568)), 'photo.jpg')
            ->post('https://api.sightengine.com/1.0/check.json', [
                'models' => 'genai',
                'api_user' => $user,
                'api_secret' => $secret,
            ]);

        if (! $response->successful() || $response->json('status') !== 'success') {
            $message = $response->json('error.message') ?? mb_substr($response->body(), 0, 300);
            throw new RuntimeException('Sightengine returned HTTP '.$response->status().': '.$message);
        }

        $score = $response->json('type.ai_generated');
        if (! is_numeric($score)) {
            throw new RuntimeException('Sightengine response had no ai_generated score.');
        }

        return self::toFlags((float) $score, $this->config);
    }

    /**
     * Score to flags. Public and static so it can be tested.
     *
     * @return array{flags: array, score: float}
     */
    public static function toFlags(float $score, array $config = []): array
    {
        $likely = (float) ($config['likely'] ?? 0.85);
        $possibly = (float) ($config['possibly'] ?? 0.5);
        $percent = (int) round($score * 100);
        $flags = [];

        if ($score >= $likely) {
            $flags[] = BasicPhotoChecker::flag('ai_generated_visual', "Looks AI-generated ({$percent}% likely, Sightengine)", 'medium', [], 'ai');
        } elseif ($score >= $possibly) {
            $flags[] = BasicPhotoChecker::flag('ai_generated_visual', "May be AI-generated ({$percent}% likely, Sightengine)", 'weak', [], 'ai');
        }

        return ['flags' => $flags, 'score' => $score];
    }
}
