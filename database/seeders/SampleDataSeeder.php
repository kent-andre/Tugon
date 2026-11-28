<?php

namespace Database\Seeders;

use App\Models\DocumentRequest;
use App\Models\Event;
use App\Models\Resident;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Demo content so the calendar and Document Requests pages don't look empty.
 * Run: php artisan db:seed --class=SampleDataSeeder   (safe to re-run)
 * Sample residents use @sample.tugon.test emails so they are easy to find and remove.
 */
class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedEvents();
        $residents = $this->seedResidents();
        $this->seedDocumentRequests($residents);
    }

    private function seedEvents(): void
    {
        // [title, category, location, start, end, all day, public, pre-registration, description]
        $events = [
            ['Feeding Program for Kids', 'health', 'Barangay Health Center', '2026-11-10 08:00', '2026-11-10 11:00', false, true, false,
                'Free lugaw and fruits for kids 2 to 6 years old. Bring your child\'s health card so the BHWs can update their weight.'],
            ['Tanod Monthly Meeting', 'assembly', 'Barangay Hall', '2026-11-13 19:00', '2026-11-13 21:00', false, false, false,
                'Roving schedule for December and the holiday checkpoints.'],
            ['Purok 2 Clean-up Drive', 'community', 'Purok 2 chapel (meet-up point)', '2026-11-21 06:00', '2026-11-21 10:00', false, true, false,
                'Bring gloves, a sako and a bolo if you have one. Snacks are on the barangay. Let\'s clear the canals before the rains.'],
            ['Free BP and Blood Sugar Check', 'health', 'Barangay Health Center', '2026-11-24 08:00', '2026-11-24 12:00', false, true, false,
                'Walk in, no appointment needed. Please fast for at least 8 hours if you want your blood sugar checked.'],
            ['SK Basketball League Opening', 'youth', 'Barangay Alejal Gym', '2026-11-27 15:00', '2026-11-27 20:00', false, true, false,
                'Parade of teams at 3 PM, first game at 5 PM. Come and cheer for your purok!'],
            ['Bonifacio Day (Office Closed)', 'holiday', null, '2026-11-30', null, true, true, false,
                'The barangay hall is closed. For emergencies, call the barangay team hotline.'],
            ['Regular Session of the Sangguniang Barangay', 'assembly', 'Barangay Session Hall', '2026-12-02 09:00', '2026-12-02 12:00', false, true, false,
                'Agenda includes the 2027 annual budget and the holiday peace and order plan. Residents are welcome to observe.'],
            ['Free Flu Shots for Seniors', 'health', 'Barangay Health Center', '2026-12-05 08:00', '2026-12-05 12:00', false, true, true,
                'For residents 60 and up. Pre-register on Tugon so we can prepare enough doses. Bring your Senior Citizen ID.'],
            ['Feast of the Immaculate Conception (Office Closed)', 'holiday', null, '2026-12-08', null, true, true, false,
                'The barangay hall is closed for the holiday.'],
            ['Parol-Making Contest', 'community', 'Barangay Covered Court', '2026-12-12 14:00', '2026-12-12 18:00', false, true, false,
                'One entry per purok, recycled materials only. Cash prizes for the top three. Judging at 5 PM.'],
            ['SK Youth Christmas Get-Together', 'youth', 'Barangay Alejal Gym', '2026-12-19 16:00', '2026-12-19 21:00', false, true, false,
                'Games, raffle and a simple salo-salo for the youth of Alejal, 15 to 30 years old.'],
            ['Pasko sa Alejal: Barangay Christmas Party', 'community', 'Barangay Covered Court', '2026-12-20 17:00', '2026-12-20 22:00', false, true, false,
                'Bring the whole family! Program, raffle and a little dance number from each purok.'],
            ['Christmas Eve and Christmas Day (Office Closed)', 'holiday', null, '2026-12-24', '2026-12-25', true, true, false,
                'Merry Christmas from Barangay Alejal! The hall reopens on December 26.'],
            ['Rizal Day (Office Closed)', 'holiday', null, '2026-12-30', null, true, true, false,
                'The barangay hall is closed for the holiday.'],
        ];

        foreach ($events as [$title, $category, $location, $start, $end, $allDay, $public, $prereg, $description]) {
            Event::updateOrCreate(['title' => $title], [
                'category' => $category,
                'description' => $description,
                'location' => $location,
                'starts_at' => Carbon::parse($start),
                'ends_at' => $end ? Carbon::parse($end) : null,
                'all_day' => $allDay,
                'is_public' => $public,
                'allows_preregistration' => $prereg,
                'created_by' => 1,
            ]);
        }
    }

    /**
     * @return array<string, Resident>
     */
    private function seedResidents(): array
    {
        // key => [first, last, purok, gender, birthdate, contact, occupation]
        $people = [
            'maricel' => ['Maricel', 'Ramos', 'Purok 2', 'Female', '1988-04-12', '09171110001', 'Sari-sari store owner'],
            'rodel' => ['Rodel', 'Bagaipo', 'Purok 4', 'Male', '1995-09-03', '09171110002', 'Construction worker'],
            'jessa' => ['Jessa Mae', 'Lumantas', 'Purok 5', 'Female', '2004-01-27', '09171110003', 'Student'],
            'nestor' => ['Nestor', 'Abellana', 'Purok 3', 'Male', '1961-11-08', '09171110004', 'Retired'],
            'lorna' => ['Lorna', 'Cabahug', 'Purok 6', 'Female', '1979-06-19', '09171110005', 'Vendor'],
            'arnel' => ['Arnel', 'Tumulak', 'Purok 2', 'Male', '1990-02-14', '09171110006', 'Tricycle driver'],
        ];

        $residents = ['kent' => Resident::where('email', 'kentandreaguilar@gmail.com')->first()];
        $number = 100;
        foreach ($people as $key => [$first, $last, $purok, $gender, $birthdate, $contact, $occupation]) {
            $number++;
            $residents[$key] = Resident::updateOrCreate(['email' => $key.'@sample.tugon.test'], [
                'first_name' => $first, 'last_name' => $last, 'birthdate' => $birthdate, 'gender' => $gender,
                'civil_status' => 'Single', 'occupation' => $occupation, 'purok' => $purok,
                'address' => $purok.', Barangay Alejal', 'contact' => $contact, 'id_type' => 'PhilSys National ID',
                'password' => 'Resident123', 'status' => 'approved', 'resident_no' => 'ALJ-2026-0'.$number,
                'approved_at' => '2026-10-01 09:00',
            ]);
        }

        return array_filter($residents);
    }

    /**
     * @param  array<string, Resident>  $residents
     */
    private function seedDocumentRequests(array $residents): void
    {
        // [ref number, resident, type, status, filed at, summary, details, note to resident]
        // One example per status (plus a vaccination), so the admin list stays short.
        $requests = [
            [3, 'kent', 'clearance', 'completed', '2026-11-06 14:05', 'School Requirement',
                ['Purpose' => 'School Requirement', 'Copies' => '1'], null],
            [5, 'jessa', 'indigency', 'ready', '2026-11-13 16:20', 'Scholarship Application',
                ['Purpose' => 'Scholarship Application'],
                'All set! Just pick it up at the secretary\'s table, 8 AM to 5 PM.'],
            [6, 'arnel', 'residency', 'rejected', '2026-11-14 11:00', 'Work Requirement',
                ['Purpose' => 'Work Requirement', 'Years of residency' => '3'],
                'The ID photo was too blurry to read. Please file again with a clearer picture of your ID.'],
            [8, 'kent', 'residency', 'processing', '2026-11-17 13:30', 'School Enrollment',
                ['Purpose' => 'School Enrollment', 'Years of residency' => '19'], null],
            [10, 'maricel', 'vaccination', 'pending', '2026-11-19 10:10', 'Routine Child Immunization, Nov 24',
                ['For' => 'Dependent', 'Dependent' => 'Princess Ramos (age 1)', 'Vaccine' => 'Routine Child Immunization', 'Preferred date' => 'Nov 24, 2026'], null],
            [12, 'rodel', 'business', 'pending', '2026-11-20 08:05', "Rodel's Vulcanizing Shop",
                ['Business name' => "Rodel's Vulcanizing Shop", 'Business address' => 'Purok 4, along the national highway', 'Type of business' => 'Vulcanizing and tire repair'], null],
        ];

        // Status path each request went through; each step lands on the next day during office hours
        $paths = [
            'pending' => ['pending'],
            'processing' => ['pending', 'processing'],
            'ready' => ['pending', 'processing', 'ready'],
            'completed' => ['pending', 'processing', 'ready', 'completed'],
            'rejected' => ['pending', 'rejected'],
        ];

        foreach ($requests as [$number, $who, $type, $status, $filedAt, $summary, $details, $note]) {
            if (! isset($residents[$who])) {
                continue;
            }
            $filed = Carbon::parse($filedAt);
            $doc = DocumentRequest::updateOrCreate(['ref' => 'DOC-2026-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT)], [
                'resident_id' => $residents[$who]->id,
                'type' => $type,
                'status' => $status,
                'summary' => $summary,
                'details' => $details,
                'files' => [],
                'note' => $note,
                'assessed' => $status !== 'pending',
                'handled_by' => $status === 'pending' ? null : 1,
            ]);
            $doc->created_at = $filed;
            $doc->updated_at = $filed;
            $doc->save();

            $doc->logs()->delete();
            foreach ($paths[$status] as $step => $stepStatus) {
                $log = $doc->logs()->create(['status' => $stepStatus, 'admin_id' => $step === 0 ? null : 1]);
                $log->created_at = $step === 0 ? $filed : $filed->copy()->addDays($step)->setTime(8 + $step, 15 * $step);
                $log->save();
            }
        }
    }
}
