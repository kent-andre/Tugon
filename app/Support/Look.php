<?php

namespace App\Support;

/**
 * Colors and icons for the resident portal. A category keeps the same color on every page.
 * Colors are class suffixes from public/css/resident.css: c-blue, c-teal, c-green, c-orange, c-rose, c-sky.
 */
class Look
{
    /** Announcement category => [color, icon] */
    public const ANNOUNCEMENT = [
        'health' => ['green', 'ti-heartbeat'],
        'advisory' => ['rose', 'ti-alert-circle'],
        'utility' => ['orange', 'ti-droplet'],
        'event' => ['blue', 'ti-calendar-event'],
        'assistance' => ['sky', 'ti-heart-handshake'],
    ];

    /** Concern category => [color, icon]. All brand blue: the category is told apart by its icon and name. */
    public const CONCERN = [
        'Crime/Safety' => ['blue', 'ti-shield'],
        'Community Safety' => ['blue', 'ti-shield'],
        'Environment' => ['blue', 'ti-leaf'],
        'Infrastructure' => ['blue', 'ti-building'],
        'Water Supply' => ['blue', 'ti-droplet'],
        'Streetlights' => ['blue', 'ti-bulb'],
        'Noise' => ['blue', 'ti-volume'],
        'Neighbor Dispute' => ['blue', 'ti-users'],
        'Other' => ['blue', 'ti-dots'],
    ];

    /**
     * Document type => color (icons come from config('pabarang.doc_types')).
     * Blue: a document picked up at the barangay hall. Green: an appointment at the health center.
     */
    public const DOCUMENT = [
        'clearance' => 'blue',
        'residency' => 'blue',
        'indigency' => 'blue',
        'business' => 'blue',
        'vaccination' => 'green',
        'id' => 'blue',
    ];

    public static function announcement(?string $category): array
    {
        return self::ANNOUNCEMENT[$category] ?? ['blue', 'ti-speakerphone'];
    }

    public static function concern(?string $category): array
    {
        return self::CONCERN[$category] ?? ['blue', 'ti-clipboard-text'];
    }

    public static function document(?string $type): string
    {
        return self::DOCUMENT[$type] ?? 'blue';
    }
}
