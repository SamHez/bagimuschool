<?php

namespace Database\Seeders;

use App\Models\Intake;
use App\Models\IntakeClass;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SchoolLaunchSeeder extends Seeder
{
    public function run(): void
    {
        $timezone = config('workflows.timezone');
        $opening = Carbon::parse('2026-12-01 00:00', $timezone)->utc();
        $intakeClosing = Carbon::parse('2027-02-01 00:00', $timezone)->utc();

        DB::transaction(function () use ($opening, $intakeClosing): void {
            $intake = Intake::where('term', 'January Intake')->where('academic_year', 2027)->first();
            if ($intake === null) {
                $intake = Intake::where('term', 'Preview intake')->latest('id')->first() ?? new Intake;
                $intake->fill([
                    'term' => 'January Intake', 'academic_year' => 2027,
                    'state' => 'published', 'opens_at' => $opening, 'closes_at' => $intakeClosing,
                ])->save();

                IntakeClass::openSchoolClasses($intake);

                SiteSetting::findOrFail(1)->update(['registration_open' => true]);
            }
            Intake::where('state', 'published')
                ->where(fn ($query) => $query->where('term', 'Preview intake')
                    ->orWhere(fn ($query) => $query->where('term', 'Intake')->where('academic_year', 2026)))
                ->update(['state' => 'closed']);

        });

        $this->call([SchoolVacancySeeder::class, SchoolGallerySeeder::class]);
    }
}
