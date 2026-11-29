<?php

namespace Database\Seeders;

use App\Models\Intake;
use App\Models\Vacancy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PreviewSchoolSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal()) {
            $this->command?->warn('School preview records can only be seeded in the local environment.');

            return;
        }

        DB::transaction(function (): void {
            $window = ['state' => 'published', 'opens_at' => now()->subDay(), 'closes_at' => now()->addMonths(2)];
            $intake = Intake::updateOrCreate(['term' => 'Preview intake', 'academic_year' => now()->year], $window);

            foreach (['Baby Class', 'Middle Class', 'Top Class', 'Primary 1', 'Primary 2'] as $name) {
                $intake->classes()->updateOrCreate(['name' => $name], ['available' => true]);
            }

            foreach ([
                'preview-early-years-educator' => [
                    'title' => 'Preview vacancy · Early Years Educator',
                    'employment_type' => 'Full-time',
                    'duties' => 'Plan play-based learning and share progress updates with families.',
                    'requirements' => 'An early childhood education qualification and classroom experience.',
                ],
                'preview-primary-class-teacher' => [
                    'title' => 'Preview vacancy · Primary Class Teacher',
                    'employment_type' => 'Full-time',
                    'duties' => 'Plan lessons, support mixed-ability classes and track pupil progress.',
                    'requirements' => 'A primary teaching qualification and experience working with children.',
                ],
                'preview-classroom-assistant' => [
                    'title' => 'Preview vacancy · Classroom Assistant',
                    'employment_type' => 'Part-time',
                    'duties' => 'Help teachers set up activities and support pupils during group work.',
                    'requirements' => 'Experience supporting children in a school or childcare setting.',
                ],
            ] as $slug => $role) {
                Vacancy::updateOrCreate(['slug' => $slug], [
                    ...$role,
                    ...$window,
                    'location' => 'Bbira–Nakabugo, Wakiso',
                    'description' => 'Sample job for testing the careers board and application form. Use synthetic details and a sample PDF.',
                ]);
            }
        });
    }
}
