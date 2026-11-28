<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Official;
use App\Models\ResidentPopup;
use Illuminate\Database\Seeder;

/**
 * Moves the hardcoded midterm content into the database.
 * Run: php artisan db:seed --class=Step6Seeder   (safe to re-run)
 * NOTE: names are not an official government record - verify with the barangay hall.
 */
class Step6Seeder extends Seeder
{
    public function run(): void
    {
        $this->seedOfficials();
        $this->seedContent();
    }

    /**
     * The officials roster. Kept separate so it can be refreshed on its own.
     */
    public function seedOfficials(): void
    {
        $officials = [
            ['council', 'Liza Bugais Adran', 'Punong Barangay', 'Overall Barangay Administration', null, '2023 - 2026', 'images/captain.jpg'],
            // Sangguniang Barangay members, in the order of the barangay's official list
            ['council', 'Francisco Sususco Intong Jr.', 'Barangay Kagawad', null, null, '2023 - 2026', 'images/sb-intong.jpg'],
            ['council', 'Catherine Peregrino Inso', 'Barangay Kagawad', null, null, '2023 - 2026', 'images/sb-cath.jpg'],
            ['council', 'Gil Berth Bahulay Maay', 'Barangay Kagawad', null, null, '2023 - 2026', 'images/sb-gil.jpg'],
            ['council', 'Julito M. Cachero', 'Barangay Kagawad', null, null, '2023 - 2026', null],
            ['council', 'Dexter C. Dagondon', 'Barangay Kagawad', null, null, '2023 - 2026', null],
            ['council', 'Arnold D. Cordero', 'Barangay Kagawad', null, null, '2023 - 2026', null],
            ['council', 'Jane N. Roper', 'Barangay Kagawad', null, null, '2023 - 2026', null],
            ['council', 'Ernan John T. Inso', 'SK Chairperson', null, null, '2023 - 2026', null],
            ['council', 'Rizza Mae Etulle Perges', 'Barangay Secretary', 'Records & Documentation', null, 'Appointed', null],
            ['council', 'Olivia Requillo Caduyac', 'Barangay Treasurer', 'Finance & Budget', null, 'Appointed', null],
            ['sk', 'Aira Mae T. Domingo', 'SK Kagawad', 'Youth Sports & Recreation', '0928 555 0112', '2023 - 2026', null],
            ['sk', 'Jhon Paul S. Ferrer', 'SK Kagawad', 'Youth Livelihood', '0929 555 0113', '2023 - 2026', null],
            ['tanod', 'Federico L. Bautista', 'Chief Barangay Tanod', 'Peace & Security', '0930 555 0114', 'Appointed', null],
            ['tanod', 'Renato P. Custodio', 'Barangay Tanod', 'Peace & Security', '0931 555 0115', 'Appointed', null],
            ['tanod', 'Alfredo M. Bello', 'Barangay Tanod', 'Peace & Security', '0932 555 0116', 'Appointed', null],
            ['lupon', 'Ernesto P. Villareal', 'Lupong Tagapamayapa Member', 'Katarungang Pambarangay', '0933 555 0117', 'Appointed', null],
        ];
        foreach ($officials as $i => [$group, $name, $position, $committee, $contact, $term, $photo]) {
            Official::updateOrCreate(
                ['name' => $name],
                compact('group', 'position', 'committee', 'contact', 'term') + ['photo_path' => $photo, 'sort_order' => $i + 1]
            );
        }

        // Public emails from the barangay's official list
        $emails = ['Ernan John T. Inso' => 'ernan.inso23@gmail.com', 'Rizza Mae Etulle Perges' => 'rizzamaeperges@gmail.com'];
        foreach ($emails as $name => $email) {
            Official::where('name', $name)->update(['email' => $email]);
        }

        // The sample SK Chairman was replaced by the real SK Chairperson (council group)
        Official::where('name', 'Kim R. Villanueva')->delete();
    }

    /**
     * Announcements and the rest of the midterm content.
     */
    private function seedContent(): void
    {
        $announcements = [
            ['event', true, 'Thank You for Joining the Barangay Assembly Day!', 'Office of the Punong Barangay', '2026-11-09 09:00',
                'Thank you to everyone who lined up at the Barangay Alejal gym for the 2nd Semester Barangay Assembly Day on November 8. Your attendance helps us plan the programs and projects for the coming year. Missed it? Visit the Barangay Hall to view the reports presented.',
                'images/assembly-day-registration.jpg'],
            ['utility', false, 'Scheduled Water Interruption - Zone 3 & Zone 4', 'Barangay Alejal Office', '2026-11-06 09:00',
                'Davao del Norte Water District has advised a scheduled water interruption in Zone 3 and Zone 4 due to pipeline maintenance. Please fill your containers and store enough water in advance. A water station will be set up near the Barangay Hall during the interruption.',
                'images/water supply.jpg'],
            ['event', false, 'Recognition Program Honors Barangay Workers and Volunteers', 'Office of the Punong Barangay', '2026-11-04 09:00',
                'Barangay Alejal held a recognition program at the barangay gym to thank our health workers, tanods, and volunteers for their service to the community this year. Congratulations to all the honorees, and thank you for serving Alejal.',
                'images/meeting of honor.jpg'],
            ['advisory', false, 'Reminder: Curfew for Minors Strictly Enforced', 'Barangay Tanod Office', '2026-09-05 09:00',
                'This is a reminder that the municipal curfew ordinance for minors (10:00 PM to 4:00 AM) is strictly enforced within Barangay Alejal. Parents and guardians are reminded of their responsibility under the ordinance.',
                null],
            ['assistance', false, '4Ps Beneficiary Validation - Ongoing until September 30', 'Barangay Social Worker', '2026-08-30 09:00',
                'Pantawid Pamilyang Pilipino Program (4Ps) beneficiaries are requested to visit the Barangay Hall for annual re-validation. Bring a valid ID and your 4Ps household ID.',
                null],
        ];
        foreach ($announcements as [$category, $pinned, $title, $postedBy, $at, $body, $imagePath]) {
            $a = Announcement::firstOrNew(['title' => $title]);
            $a->fill(['category' => $category, 'pinned' => $pinned, 'posted_by' => $postedBy, 'body' => $body, 'image_path' => $imagePath]);
            $a->created_at = $at;
            $a->updated_at = $at;
            $a->save();
        }

        ResidentPopup::firstOrCreate(['id' => 1], [
            'enabled' => true,
            'category' => 'event',
            'title' => 'Barangay Assembly, September 28',
            'body' => 'All registered residents are invited to the Barangay Assembly at 2:00 PM at the Barangay Hall covered court, where the annual budget and community programs will be presented.',
        ]);
    }
}
