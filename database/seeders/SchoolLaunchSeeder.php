<?php

namespace Database\Seeders;

use App\Models\Intake;
use App\Models\SiteSetting;
use App\Models\Vacancy;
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
        $vacancyClosing = Carbon::parse('2027-01-16 00:00', $timezone)->utc();

        DB::transaction(function () use ($opening, $intakeClosing, $vacancyClosing): void {
            $intake = Intake::where('term', 'January Intake')->where('academic_year', 2027)->first();
            if ($intake === null) {
                $intake = Intake::where('term', 'Preview intake')->latest('id')->first() ?? new Intake;
                $intake->fill([
                    'term' => 'January Intake', 'academic_year' => 2027,
                    'state' => 'published', 'opens_at' => $opening, 'closes_at' => $intakeClosing,
                ])->save();

                foreach (['Baby Class', 'Middle Class', 'Top Class', 'Primary 1', 'Primary 2'] as $name) {
                    $intake->classes()->firstOrCreate(['name' => $name], ['available' => true]);
                }

                SiteSetting::findOrFail(1)->update(['registration_open' => true]);
            }
            Intake::where('state', 'published')
                ->where(fn ($query) => $query->where('term', 'Preview intake')
                    ->orWhere(fn ($query) => $query->where('term', 'Intake')->where('academic_year', 2026)))
                ->update(['state' => 'closed']);

            foreach ([
                'early-years-educator' => [
                    'title' => 'Early Years Educator',
                    'employment_type' => 'Full-time',
                    'description' => 'Support young children as they build confidence, make friends and learn through play.',
                    'duties' => 'Plan age-appropriate learning activities, observe children’s progress and share updates with families.',
                    'requirements' => 'An early childhood education qualification and classroom experience.',
                ],
                'primary-class-teacher' => [
                    'title' => 'Primary Class Teacher',
                    'employment_type' => 'Full-time',
                    'description' => 'Guide primary pupils as they develop their skills and become more independent learners.',
                    'duties' => 'Plan lessons, adapt to pupils’ needs, track progress and communicate with families.',
                    'requirements' => 'A primary teaching qualification and experience working with children.',
                ],
                'classroom-assistant' => [
                    'title' => 'Classroom Assistant',
                    'employment_type' => 'Part-time',
                    'description' => 'Work with teachers to prepare activities and support children during classroom routines.',
                    'duties' => 'Prepare learning materials, support group work and help keep the classroom organised.',
                    'requirements' => 'Experience supporting children in a school or childcare setting.',
                ],
            ] as $slug => $role) {
                $old = Vacancy::whereSlug('preview-'.$slug)->first();
                if (Vacancy::whereSlug($slug)->exists()) {
                    $old?->update(['state' => 'archived']);

                    continue;
                }

                ($old ?? new Vacancy)->fill([
                    ...$role, 'slug' => $slug, 'location' => config('site.location'),
                    'state' => 'published', 'opens_at' => $opening, 'closes_at' => $vacancyClosing,
                ])->save();
            }
        });

        $this->call(SchoolGallerySeeder::class);
    }
}
