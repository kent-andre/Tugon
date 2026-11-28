<?php

namespace App\Console\Commands;

use App\Models\Official;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

// php artisan officials:demo            save the real council, then show made-up officials instead
// php artisan officials:demo --restore  put the saved real council back
//
// For demos and presentations only. Every name, birthdate and detail below is invented and
// belongs to no real person; the real council is never edited, only set aside and restored.
class DemoOfficialsCommand extends Command
{
    protected $signature = 'officials:demo {--restore : Put the real council back}';

    protected $description = 'Swap the Barangay Council for made-up demo officials, or restore the real one';

    private const BACKUP = 'officials-council-backup.json';

    /**
     * Made-up council: [name, position, committee, term, birthdate, bio].
     *
     * @var list<array{0: string, 1: string, 2: string, 3: string, 4: string, 5: string}>
     */
    private const DEMO_COUNCIL = [
        ['Ramon Dizon Villaflor', 'Punong Barangay', 'Overall Barangay Administration', '2023 - 2026', '1968-03-12',
            'Former purok leader and farmer. Focused on farm-to-market roads and a faster response to every report.'],
        ['Teresita Llamas Cabrera', 'Barangay Kagawad', 'Committee on Health', '2023 - 2026', '1975-08-27',
            'Retired midwife. Runs the monthly free check-ups with the Barangay Health Workers.'],
        ['Rodel Pantaleon Ybañez', 'Barangay Kagawad', 'Committee on Peace and Order', '2023 - 2026', '1979-11-04',
            'Works with the tanods on night patrols and the holiday checkpoints.'],
        ['Marites Gonzaga Aranas', 'Barangay Kagawad', 'Committee on Education', '2023 - 2026', '1983-01-19',
            'Public school teacher. Leads the reading program and school supply drives.'],
        ['Ernesto Lumanog Bacus', 'Barangay Kagawad', 'Committee on Agriculture', '2023 - 2026', '1966-06-30',
            'Rice and banana farmer. Helps farmers apply for seeds, fertilizer and crop insurance.'],
        ['Josephine Abellana Tumulak', 'Barangay Kagawad', 'Committee on Environment', '2023 - 2026', '1981-09-08',
            'Organizes the purok clean-up drives and the waste segregation program.'],
        ['Danilo Sarsalejo Pepito', 'Barangay Kagawad', 'Committee on Infrastructure', '2023 - 2026', '1972-12-15',
            'Former foreman. Follows up on road, drainage and streetlight repairs.'],
        ['Glenda Mahinay Rosales', 'Barangay Kagawad', 'Committee on Appropriations', '2023 - 2026', '1977-04-22',
            'Reviews the barangay budget and the yearly spending report.'],
        ['Angelica Suson Bernales', 'Barangay Secretary', 'Records & Documentation', 'Appointed', '1988-07-03',
            'Keeps the barangay records and prepares clearances, certificates and the minutes of sessions.'],
        ['Noel Cabatingan Lagura', 'Barangay Treasurer', 'Finance & Budget', 'Appointed', '1974-02-11',
            'Handles barangay funds, collections and the financial reports.'],
    ];

    public function handle(): int
    {
        if (app()->isProduction()) {
            $this->error('Demo officials are for test copies of the site only, not production.');

            return self::FAILURE;
        }

        return $this->option('restore') ? $this->restore() : $this->swapInDemo();
    }

    private function swapInDemo(): int
    {
        $disk = Storage::disk('local');
        if ($disk->exists(self::BACKUP)) {
            $this->error('Demo officials are already showing. Run officials:demo --restore first.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($disk) {
            $real = DB::table('officials')->where('group', 'council')->get();
            $disk->put(self::BACKUP, $real->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            DB::table('officials')->where('group', 'council')->delete();

            foreach (self::DEMO_COUNCIL as $i => [$name, $position, $committee, $term, $birthdate, $bio]) {
                Official::create([
                    'group' => 'council', 'name' => $name, 'position' => $position, 'committee' => $committee,
                    'term' => $term, 'birthdate' => $birthdate, 'bio' => $bio, 'sort_order' => $i + 1,
                ]);
            }
        });

        $this->info('Demo officials are showing. The real council is saved; run officials:demo --restore to bring it back.');

        return self::SUCCESS;
    }

    private function restore(): int
    {
        $disk = Storage::disk('local');
        if (! $disk->exists(self::BACKUP)) {
            $this->error('Nothing to restore: demo officials are not showing.');

            return self::FAILURE;
        }

        $real = json_decode($disk->get(self::BACKUP), true);

        DB::transaction(function () use ($real) {
            DB::table('officials')->where('group', 'council')->delete();
            DB::table('officials')->insert($real);
        });
        $disk->delete(self::BACKUP);

        $this->info('The real council is back ('.count($real).' officials).');

        return self::SUCCESS;
    }
}
