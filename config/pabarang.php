<?php

/*
 | Shared lists for Tugon. Admin and resident pages read these so the
 | labels, icons and allowed values can never drift apart again.
 */
return [

    // Barangay details used on summons, emails and printed forms. Set them in .env.
    'barangay_name' => env('BARANGAY_NAME', 'Barangay Alejal'),
    'barangay_address' => env('BARANGAY_ADDRESS', 'Carmen, Davao del Norte'),
    'captain_name' => env('BARANGAY_CAPTAIN', 'Hon. Liza Bugais Adran'),
    'hearing_place' => env('HEARING_PLACE', 'Barangay Hall, Barangay Alejal'),

    // Welcome message from the Punong Barangay (Home and About pages).
    // DRAFT: have the Captain read and approve these words before going live.
    // One entry per language (en, fil, ceb). A missing language falls back to English.
    'captain_message' => [
        'en' => 'Tugon was made so that no concern in Alejal goes unheard. A broken streetlight, a blocked drainage, a problem in your purok: send it here, and the officials responsible will see it and act on it. You can follow your report until it is resolved, and see for yourself what the barangay is doing.',
        'fil' => null,
        'ceb' => null,
    ],

    // Public Facebook page of the barangay, shown in the footer. Leave empty to hide.
    'facebook_url' => env('BARANGAY_FACEBOOK'),

    // Places marked on the "Find your way" map on About. Leave a place out until its
    // exact spot is confirmed: a wrong pin (e.g. an evacuation area) is worse than none.
    // type: hall | health | school | evacuation | church | court | other
    // Get lat/lng in Google Maps: right-click the spot and click the numbers to copy them.
    'map_places' => [
        // ['name' => 'Barangay Hall', 'type' => 'hall', 'lat' => 7.0000, 'lng' => 125.0000, 'note' => 'Office hours: weekdays'],
    ],
    // Map center when no places are set (same point the report form uses)
    'map_center' => ['lat' => 7.3850, 'lng' => 125.6582],

    // Barangay emergency team hotline. When empty, pages point residents to 911 instead.
    'hotline' => env('BARANGAY_HOTLINE'),

    // Public contact details for the site footer. Leave a value empty to hide that line.
    'office_phone' => env('BARANGAY_PHONE'),
    'office_email' => env('BARANGAY_EMAIL'),
    'office_hours' => env('BARANGAY_OFFICE_HOURS'),

    // Punong Barangay login created by AccountSeeder. Set them in .env.
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),

    // Puroks of Barangay Alejal, in display order. The registration form, the concern
    // forms and the admin filters all read this list, and the server only accepts these.
    'puroks' => [
        'Purok 1A', 'Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6',
        'Purok 7A', 'Purok 7B', 'Purok 8', 'Purok 9A', 'Purok 9B', 'Purok 9C',
    ],

    // Document request types (key = value stored in document_requests.type)
    'doc_types' => [
        'clearance' => ['name' => 'Barangay Clearance',       'icon' => 'ti-file-certificate',
            'purposes' => ['Employment', 'School Requirement', 'Travel / Passport Application', 'Business Permit', 'Other']],
        'residency' => ['name' => 'Certificate of Residency', 'icon' => 'ti-home-check',
            'purposes' => ['School Enrollment', 'Work Requirement', 'Travel', 'Other']],
        'indigency' => ['name' => 'Certificate of Indigency', 'icon' => 'ti-heart-handshake',
            'purposes' => ['Medical Assistance', 'Scholarship Application', 'Burial Assistance', 'Other']],
        'business' => ['name' => 'Business Clearance',       'icon' => 'ti-briefcase'],
        'vaccination' => ['name' => 'Vaccination Scheduling',   'icon' => 'ti-vaccine',
            'vaccines' => ['COVID-19', 'Flu (Influenza)', 'Anti-Rabies', 'Pneumonia', 'Routine Child Immunization', 'Other']],
        'id' => ['name' => 'Senior Citizen / PWD ID',  'icon' => 'ti-id-badge-2',
            'disabilities' => ['Physical/Mobility', 'Visual', 'Hearing', 'Intellectual', 'Psychosocial', 'Other']],
    ],

    // Announcement categories (key => tag label shown to residents)
    'announcement_categories' => [
        'health' => 'HEALTH',
        'advisory' => 'ADVISORY',
        'utility' => 'UTILITY NOTICE',
        'event' => 'EVENTS',
        'assistance' => 'ASSISTANCE PROGRAMS',
    ],

    // Calendar categories: label and color. Blotter hearings use 'hearing'
    // (admin calendar only, never shown to residents).
    'event_categories' => [
        'assembly' => ['label' => 'Assembly / Session',      'color' => '#007F94'],
        'health' => ['label' => 'Health',                  'color' => '#1E9E5A'],
        'community' => ['label' => 'Community',               'color' => '#E08A1E'],
        'youth' => ['label' => 'Youth / SK',              'color' => '#8E44AD'],
        'holiday' => ['label' => 'Holiday / Office closed', 'color' => '#D64545'],
    ],
    'hearing_color' => '#6A7476',

    // FR-33 / DB-09: exactly four official groups, in display order.
    'official_groups' => [
        'council' => 'Barangay Council',
        'sk' => 'Sangguniang Kabataan (SK)',
        'tanod' => 'Barangay Tanod',
        'lupon' => 'Lupong Tagapamayapa',
    ],
];
